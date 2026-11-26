<?php

namespace App\Jobs\UpkeepScheduleArea;

use App\Libraries\Wablas;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class FinishUpkeepScheduleAreaIfNotApproveIn48Hour implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public $upkeep_schedule_area_uuid;

    public function __construct($data)
    {
        $this->upkeep_schedule_area_uuid = $data['upkeep_schedule_area_uuid'];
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

            $upkeep_schedule_area = app('GetUpkeepScheduleArea')->execute([
                'upkeep_schedule_area_uuid' => $this->upkeep_schedule_area_uuid
            ],true)['data'];

            if ($upkeep_schedule_area!=null and $upkeep_schedule_area->status == 3) {
                app('UpdateUpkeepScheduleAreaService')->execute([
                    "upkeep_schedule_area_uuid" => $this->upkeep_schedule_area_uuid,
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
