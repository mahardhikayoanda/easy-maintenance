<?php

namespace App\Console\Commands;

use App\Libraries\Wablas;
use App\Models\MaintenanceReminder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExecuteMaintenanceReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:execute_maintenance_reminder';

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

            $maintenance_reminders = MaintenanceReminder::where('deleted_at', null)
                ->whereRaw('to_timestamp(reminder_date)::date <= ?::date', [now()->format('Y-m-d')])
                ->where('reminder_no',49429119)
                ->get();

            foreach ($maintenance_reminders as $row) {
                $user = User::find($row->created_by);

                $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                    'user_uuid' => $user->uuid,
                    'site_uuid' => $row->site->uuid
                ])['data'];



                if ($can_receive_notification) {
                    //bulanan
                    if ($row->reminder_type_id == 1) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addMonths($row->day_repeat)->format('U');
                        //mingguan
                    } else if ($row->reminder_type_id == 2) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addDays(7)->format('U');
                        //one time
                    } else if ($row->reminder_type_id == 3) {
                        $row->deleted_at = now()->format('U');
                        $row->is_active = false;
                        //3 bulan
                    } else if ($row->reminder_type_id == 4) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addMonths(3)->format('U');
                        // 4 bulan
                    } else if ($row->reminder_type_id == 5) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addMonths(4)->format('U');
                        // 6 bulan
                    } else if ($row->reminder_type_id == 6) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addMonths(6)->format('U');
                    }
                    // 1 Tahun
                    else if ($row->reminder_type_id == 7) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->years(1)->format('U');
                    }
                    // 2 Minggu
                    else if ($row->reminder_type_id == 8) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addWeeks(2)->format('U');
                    }
                    // 2 Bulan
                    else if ($row->reminder_type_id == 9) {
                        $row->reminder_date = Carbon::parse((int)$row->reminder_date)->addMonths(2)->format('U');
                    }

                    $row->save();
                    Wablas::sendWhatsApp([
                        "phone_number" => $user->phone_number,
                        "message" => $wa['text'] = $row->siteAsset->name . ", " . $row->title . "\n" . $row->text
                    ]);
                }
            }
            Wablas::sendWhatsApp([
                "phone_number" => '085659282624',
                "message" => 'Execute Maintenance Reminder Success'
            ]);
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
