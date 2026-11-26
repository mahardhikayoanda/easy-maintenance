<?php

namespace App\Jobs\Attendance;

use App\Models\HrmsUserRoleInformation;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class AbsentOutifItHasNotBeenAbsentFor24hours implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
    * Execute the job.
    *.
    * @return voideb
    */
    public function handle()
    {
        $dto = $this->data;


        try {
            DB::beginTransaction();

            $attendance = Attendance::where('uuid', $dto['attendance_uuid'])
            ->where('deleted_at',null)
            ->first();

            if ($attendance!=null and $attendance->absent_out == null) {
                app('UpdateAttendance')->execute([
                    "attendance_uuid" => $dto['attendance_uuid'],
                    "selfie_out_uuid" => $dto['selfie_uuid'],
                    'absent_out' => now()->timestamp,
                    'timezone_out' => $dto['timezone'],
                    'lat_out' => $dto['lat'],
                    'lng_out' => $dto['lng'],
                    'current_location_out' => $dto['current_location'],
                ],true);
            }

            DB::commit();
        } catch (\Exception $ex){
            DB::rollBack();
            Wablas::sendWhatsApp([
                'phone_number' => '085659282624',
                'message' => 'Caught exception: "' . $ex->getMessage() . '" on line ' . $ex->getLine() . ' of ' . $ex->getFile()
            ]);
        }

    }
}
