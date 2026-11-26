<?php
namespace App\Services\MaintenanceAssetService;

use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Notification\BroadcastBackgroundNotification;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceAssetReport;
use App\Models\TechnicianWhoInChargeOfMaintenance;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StartMaintenanceAsset extends DefaultService implements ServiceInterface {


    public function process ($dto) {

        $dto = $this->prepare($dto);
        $maintenance_asset = MaintenanceAsset::find($dto['maintenance_asset_id']);

        // update: hanya bisa start kalau status schedule sudah berjalan
        if ($dto['is_start'] === true and $maintenance_asset->maintenanceSchedule->status != 2){
            throw new CustomException('Jadwal maintenance belum dimulai.');
        }

        // update: teknisi yang bisa start maintenance aset hanya teknisi yang start schedule
        if ($dto['is_start'] === true and $maintenance_asset->technician_id != $dto['technician_id']){
            throw new CustomException('Hanya bisa dimulai oleh teknisi yang memulai jadwal maintenance.');
        }

        if (isset($dto['is_start']) and $dto['is_start'] === true) {

            //cek pengecekan menggunakan template atau custom
            $site_uuid = $maintenance_asset->siteAsset->site->uuid;
            $site_asset_category_uuid = $maintenance_asset->siteAsset->assetCategory->uuid;
            $site_asset_sub_category_uuid = $maintenance_asset->siteAsset->assetSubCategory->uuid;
            if (count($maintenance_asset->maintenanceAssetReport) < 1 or $maintenance_asset->maintenanceAssetReport == null) {
                $handling_type_template = app('GetHandlingTypeTemplate')->execute([
                    'site_uuid' => $site_uuid,
                    'asset_category_uuid' => $site_asset_category_uuid,
                    'asset_sub_category_uuid' => $site_asset_sub_category_uuid
                ]);

                if (!empty($handling_type_template['data'][0]->handlingTypeTemplateItem) and !empty($handling_type_template['data'][0]) and $handling_type_template['data'][0] != null) {
                    $site_asset_handling_type_ids = [];

                    foreach ($handling_type_template['data'][0]->handlingTypeTemplateItem->sortBy('row_index') as $index => $row) {
                        $site_asset_handling_type_ids[$index] = $row ->maintenanceAssetHandlingType->id;
                    }

                    if (empty($site_asset_handling_type_ids) or count($site_asset_handling_type_ids) <= 0) {
                        throw new CustomException('Belum ada daftar pengencekan untuk aset '. $maintenance_asset->siteAsset->name .' harap hubuungi admin untuk menambahkan pengecekan');
                    }

                } else {
                    $site_asset_handling_type_ids = app('GetMaintenanceAssetHandlingType')->execute([
                        'asset_category_uuid' => $site_asset_category_uuid,
                        'asset_sub_category_uuid' => $site_asset_sub_category_uuid
                    ],
                    )['data']->pluck('id')->toArray();
                    // ambil dari kategori
                }


                //asign maintenance asset handling type to asset
                foreach ($site_asset_handling_type_ids as $index => $row) {
                    $maintenance_asset_report = new MaintenanceAssetReport;
                    $maintenance_asset_report->row_index = $index+1;
                    $maintenance_asset_report->maintenance_asset_id = $dto['maintenance_asset_id'];
                    $maintenance_asset_report->maintenance_asset_handling_type_id = $row;

                    $this->prepareAuditActive($maintenance_asset_report);
                    $this->prepareAuditInsert($maintenance_asset_report);
                    $maintenance_asset_report->save();
                }
            }

            // handle notif kirim ke teknisi
            if ($maintenance_asset->technician_id == null) {
                $maintenance_schedule = $maintenance_asset->maintenanceSchedule;

                // Broadcast ke teknisi lain ketika ada teknisi yang mulai pengerjaan
                // $technicians = $maintenance_asset->maintenanceSchedule->technicianWhoInChargeOfMaintenance->whereNotIn('technician_id',[$dto['technician_id']]);
                $technicians = TechnicianWhoInChargeOfMaintenance::where('maintenance_schedule_id', $maintenance_schedule->id)->get();
                foreach ($technicians as $technician) {
                    $tec = auth()->user()->name;
                    $siteName = $maintenance_schedule->site->name;
                    $siteAssetName = $maintenance_asset->siteAsset->name;
                    $maintenance_type = $maintenance_schedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';
                    // BroadcastBackgroundNotification::dispatch([
                    //     'uuid' => $technician->uuid,
                    //     'notification' => [
                    //         "user_id" => $technician->technician_id,
                    //         "source_id" => $maintenance_schedule->maintenance_type_id,
                    //         "data" => json_encode([
                    //             'maintenance_schedule_uuid' => $maintenance_asset->maintenanceSchedule->uuid
                    //         ]),
                    //         "notification_type_id" => 3,
                    //         "title" => "Maintenance Telah Dimulai",
                    //         'text' => "Teknisi $tec telah memulai maintenance $maintenance_type untuk Aset $siteAssetName di $siteName"
                    //         // "text" => json_encode([
                    //         //     "code" => 2,
                    //         //     "type" => $maintenance_schedule->maintenance_type_id,
                    //         //     "date_time" => $maintenance_schedule->datetime,
                    //         //     "site_name" => $maintenance_schedule->site->name,
                    //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
                    //         //     "user" => auth()->user()->name
                    //         // ])
                    //     ],
                    // ]);

                    BroadcastFCMNotification::dispatch([
                        "topic" => $technician->technician->uuid,
                        "data" => [
                            "title" => "Maintenance Telah Dimulai",
                            'body' => "Teknisi $tec telah memulai maintenance $maintenance_type untuk Aset $siteAssetName di $siteName"
                        ],
                        "other_config" => [
                            "user_id" => $technician->technician_id,
                            "source_id" => $maintenance_schedule->maintenance_type_id,
                            "data" => json_encode([
                                'maintenance_schedule_uuid' => $maintenance_asset->maintenanceSchedule->uuid
                            ]),
                            "notification_type_id" => 3,
                            "title" => "Maintenance Telah Dimulai",
                            'text' => "Teknisi $tec telah memulai maintenance $maintenance_type untuk Aset $siteAssetName di $siteName"
                        ]
                    ]);

                }
                $maintenance_asset->technician_id = $dto['technician_id'];
            }

            //Update maintenance asset status to 'Dalam Pengerjaan'
            $maintenance_asset->maintenance_asset_status_id = 2;
            $maintenance_asset->asset_location = $maintenance_asset->siteAsset->asset_location;
            $maintenance_asset->start_at = now()->timestamp;

            $this->prepareAuditUpdate($maintenance_asset);
            $maintenance_asset->save();

            // $maintenance_asset->maintenanceSchedule->status = 2;
            // $maintenance_asset->maintenanceSchedule->save();

        }


        $result = MaintenanceAsset::where('id',$dto['maintenance_asset_id'])
        ->where('deleted_at',null)
        ->with('maintenanceSchedule',
        'technician',
        'technicianOnAssetMaintenance.technician',
        'maintenanceSchedule.technicianWhoInChargeOfMaintenance.technician',
        'siteAsset',
        'siteAsset.assetBrand',
        'siteAsset.site',
        'maintenanceAssetReport.maintenanceAssetHandlingType',
        'maintenanceAssetReport.maintenanceAssetReportImageBefore.photo',
        'maintenanceAssetReport.maintenanceAssetReportImageAfter.photo',
        'maintenanceAssetComplaintInformation.maintenanceAssetComplaintImage.photo')
        ->first();

        if ($result == null)
        throw new CustomException('Maintenance asset schedule not found');



        $this->results['message'] = "Maintenance asset successfully start";
        $this->results['data'] = $result;

    }

    public function prepare ($dto) {
        $dto['maintenance_asset_id'] = $this->findIdByUuid(MaintenanceAsset::query(), $dto['maintenance_asset_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_asset_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_assets')]
        ];
    }

}
