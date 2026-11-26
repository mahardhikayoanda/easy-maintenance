<?php
namespace App\Services\MaintenanceScheduleService;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Notification\BroadcastBackgroundNotification;
use App\Libraries\Pusher;
use App\Models\MaintenanceSchedule;
use App\Models\TechnicianOnAssetMaintenance;
use App\Models\TechnicianWhoInChargeOfMaintenance;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $maintenance_schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);

        if ($maintenance_schedule->status != 1 && auth()->user()->userRole->role_id != 1) {
            throw new CustomException('Hanya jadwal dengan status baru yang bisa dihapus');
        }

        foreach ($maintenance_schedule->technicianWhoInChargeOfMaintenance as $row) {
            // TechnicianWhoInChargeOfMaintenance::where('maintenance_schedule_id',$maintenance_schedule->id)
            // ->where('technician_id', $row->technician_id)->delete();

            $user = auth()->user()->name;
            $siteName = $maintenance_schedule->site->name;
            $siteAssetName = $maintenance_schedule->maintenanceAsset[0]->siteAsset->name;
            $maintenance_type = $maintenance_schedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';


            // BroadcastBackgroundNotification::dispatch([
            //     'uuid' => $row->technician->uuid,
            //     'notification' => [
            //         "user_id" => $row->technician_id,
            //         "source_id" => $maintenance_schedule->maintenance_type_id,
            //         "notification_type_id" => 3,
            //         "is_pending" => false,
            //         "data" => json_encode([
            //             'maintenance_schedule_uuid' => $maintenance_schedule->uuid
            //         ]),
            //         "title" => "Jadwal Dihapus",
            //         "text" => "⁠Maintenance $maintenance_type dihapus oleh $user untuk Aset $siteAssetName di $siteName"
            //         // "text" => json_encode([
            //         //     "code" => 6 ,
            //         //     "type" => $maintenance_schedule->maintenance_type_id,
            //         //     "date_time" => $maintenance_schedule->datetime,
            //         //     "site_name" => $maintenance_schedule->site->name,
            //         //     "site_asset_name" => $maintenance_schedule->maintenanceAsset[0]->siteAsset->name,
            //         //     "user" => null
            //         // ])
            //     ],
            // ]);

            BroadcastFCMNotification::dispatch([
                "topic" => $row->technician->uuid,
                "data" => [
                    "title" => "Jadwal Dihapus",
                    "body" => "Maintenance $maintenance_type dihapus oleh $user untuk Aset $siteAssetName di $siteName"
                ],
                "other_config" => [
                    "user_id" => $row->technician_id,
                    "source_id" => $maintenance_schedule->maintenance_type_id,
                    "notification_type_id" => 3,
                    "is_pending" => false,
                    "data" => json_encode([
                        'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                    ]),
                    "title" => "Jadwal Dihapus",
                    "text" => "Maintenance $maintenance_type dihapus oleh $user untuk Aset $siteAssetName di $siteName"
                ]
            ]);
        }

        foreach ($maintenance_schedule->maintenanceAsset as $row) {
            // TechnicianOnAssetMaintenance::where('maintenance_asset_id',$row->id)->delete();
            $this->activeAndRemoveData($row, $dto);
        }



        $this->results['message'] = "Maintenance Schedule Successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($maintenance_schedule, $dto);
    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_schedule_uuid' => ['required','uuid', new ExistsUuid('maintenance_schedules')]
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}
