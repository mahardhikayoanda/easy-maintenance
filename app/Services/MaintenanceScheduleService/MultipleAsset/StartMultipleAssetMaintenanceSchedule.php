<?php
namespace App\Services\MaintenanceScheduleService\MultipleAsset;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Models\MaintenanceSchedule;
use App\Models\SiteAsset;
use App\Models\TechnicianWhoInChargeOfMaintenance;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StartMultipleAssetMaintenanceSchedule extends DefaultService implements ServiceInterface {


    public function process ($dto) {

        $dto = $this->prepare($dto);
        $mt_schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);

        if ($mt_schedule->status == 2)
        throw new CustomException('Schedule already started');


        if (isset($dto['is_start']) and $dto['is_start'] === true) {
            $mt_schedule->status = 2;
            $this->prepareAuditUpdate($mt_schedule);
            $mt_schedule->save();

            foreach ($mt_schedule->maintenanceAsset as $item){
                $item->technician_id = $dto['technician_id'];
                $item->save();
            }

            // Broadcast ke teknisi lain ketika ada teknisi yang mulai pengerjaan. update: diambil dari tabel baru technicianOnAssetMaintenance
            $technicians = $mt_schedule->technicianWhoInChargeOfMaintenance->whereNotIn('technician_id',[$dto['technician_id']]);
            foreach ($technicians as $technician) {
                $tec = auth()->user()->name;
                $siteName = $mt_schedule->site->name;
                $siteAssetName = $dto['all_site_asset_names'];
                $maintenance_type = $mt_schedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';

                BroadcastFCMNotification::dispatch([
                    "topic" => $technician->uuid,
                    "data" => [
                        "title" => "Maintenance Schedule Telah Dimulai",
                        'body' => "Teknisi $tec telah memulai jadwal maintenance $maintenance_type untuk Aset $siteAssetName di $siteName"
                    ],
                    "other_config" => [
                        "user_id" => $technician->technician_id,
                        "source_id" => $mt_schedule->maintenance_type_id,
                        "data" => json_encode([
                            'maintenance_schedule_uuid' => $mt_schedule->uuid
                        ]),
                        "notification_type_id" => 3,
                        "title" => "Maintenance Schedule Telah Dimulai",
                        'text' => "Teknisi $tec telah memulai jadwal maintenance $maintenance_type untuk Aset $siteAssetName di $siteName"
                    ]
                ]);

            }
        }

        $result = MaintenanceSchedule::where('id',$dto['maintenance_schedule_id'])
        ->where('deleted_at',null)
        ->first();

        if ($result == null)
        throw new CustomException('Maintenance schedule schedule not found');

        $this->results['message'] = "Maintenance schedule successfully start";
        $this->results['data'] = $result;

    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);

        $schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);

        $site_asset_ids = $schedule->maintenanceAsset->pluck('site_asset_id')->toArray();
        $dto['all_site_asset_names'] = implode(', ',SiteAsset::whereIn('id', $site_asset_ids)->pluck('name')->toArray());

        // validasi teknisi yang memulai
        $technician_ids = TechnicianWhoInChargeOfMaintenance::where('maintenance_schedule_id', $dto['maintenance_schedule_id'])
        ->pluck('technician_id')->toArray();
        
        if (!in_array($dto['technician_id'], $technician_ids)){
            throw new CustomException('Teknisi tidak ditugaskan dalam jadwal maintenance ini.');
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')]
        ];
    }

}
