<?php

namespace App\Jobs\Attendance;

use App\Libraries\Wablas;
use App\Models\Housekeeping\Attendance\Attendance as HSKAttendance;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class HousekeepingAbsentOutIfItHasNotBeenAbsentFor24hours implements ShouldQueue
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
            $start_today_datetime = Carbon::now()->startOfDay()->timestamp;
            $end_today_datetime = Carbon::now()->endOfDay()->timestamp;

            $attendance = HSKAttendance::whereBetween('created_at', [$start_today_datetime, $end_today_datetime])
            ->where('housekeeping_id', $dto['housekeeping_id'])
            ->orderBy('id', 'desc')
            ->first();

            if ($attendance!=null and $attendance->type == 'check_in') {
                app('StoreHSKAttendanceService')->execute([
                    "housekeeping_id" => $dto['housekeeping_id'],
                    "type" => "check_out",
                    "photo_id" => $dto['photo_id'],
                    "latitude" => $dto['latitude'],
                    "longitude" => $dto['latitude'],
                    "remark" => "auto check out",
                    "timezone" => 7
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
