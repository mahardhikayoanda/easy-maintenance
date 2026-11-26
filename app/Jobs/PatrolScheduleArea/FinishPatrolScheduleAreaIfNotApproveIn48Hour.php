<?php

namespace App\Jobs\PatrolScheduleArea;

use App\Libraries\Wablas;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class FinishPatrolScheduleAreaIfNotApproveIn48Hour implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public $patrol_schedule_area_uuid;

    public function __construct($data)
    {
        $this->patrol_schedule_area_uuid = $data['patrol_schedule_area_uuid'];
    }

    /**
    * Execute the job.
    *.
    * @return voideb
    */
    public function handle()
    {
        try {
            DB::beginTransaction();

            $patrol_schedule_area = app('GetPatrolScheduleArea')->execute([
                'patrol_schedule_area_uuid' => $this->patrol_schedule_area_uuid
            ],true)['data'];

            if ($patrol_schedule_area!=null and $patrol_schedule_area->status == 3) {
                app('UpdatePatrolScheduleAreaService')->execute([
                    "patrol_schedule_area_uuid" => $this->patrol_schedule_area_uuid,
                    'status' => 5,
                    'approved_at' => now()->timestamp,
                    'approved_by' => -1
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
