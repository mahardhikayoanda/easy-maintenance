<?php

namespace App\Console\Commands;

use App\Libraries\Wablas;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateAttendanceSchedule extends Command
{
    /**
    * The name and signature of the console command.
    *
    * @var string
    */
    protected $signature = 'command:generate_attendance_schedule';

    /**
    * The console command description.
    *
    * @var string
    */
    protected $description = 'Execute Maintenance Reminder';

    /**
    * Create a new command instance.
    *
    * @return void
    */
    public function __construct()
    {
        parent::__construct();
    }

    /**.
    * Execute the console command.
    *
    * @return int
    */
    public function handle()
    {

        try {
            DB::beginTransaction();
            $technicians = User::where('deleted_at',null)
            ->whereHas('userRole', function ($q) {
                $q->where('role_id',2);
            })->get();

            foreach ($technicians as $technician) {
                $check_schedule = DB::select("select * from attendances where to_timestamp(absent_schedule)::date = ?::date and user_id = ?",[now()->format('Y-m-d'), $technician->id]);
                if (!isset($check_schedule[0])) {
                    app('StoreAttendance')->execute([
                        'user_uuid' => $technician->uuid,
                        "absent_schedule" => now()->timestamp,
                    ],true);
                }
            }
            DB::commit();
            return 0;
        } catch (\Exception $ex) {
            DB::rollBack();
            Wablas::sendWhatsApp([
                "phone_number" => '085659282624',
                "message" => 'Caught exception: "' . $ex->getMessage() . '" on line ' . $ex->getLine() . ' of ' . $ex->getFile()
            ]);
        }

    }
}
