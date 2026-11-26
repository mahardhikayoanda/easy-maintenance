<?php

namespace App\Jobs\MaintenanceAsset;

use App\Models\HrmsUserRoleInformation;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class FinishMaintenanceAssetIfNotApproveIn48Hour implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
    * Create a new job instance.
    *
    * @return void
    */
    public $maintenance_asset_uuid;

    public function __construct($data)
    {
        $this->maintenance_asset_uuid = $data['maintenance_asset_uuid'];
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

            $maintenance_asset = app('GetMaintenanceAsset')->execute([
                'maintenance_asset_uuid' => $this->maintenance_asset_uuid
            ],true)['data'];

            if ($maintenance_asset!=null and $maintenance_asset->maintenance_asset_status_id == 3) {
                app('ApproveOrRejectMaintenanceAsset')->execute([
                    "maintenance_asset_uuid" => $this->maintenance_asset_uuid,
                    'is_approve' => true,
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
