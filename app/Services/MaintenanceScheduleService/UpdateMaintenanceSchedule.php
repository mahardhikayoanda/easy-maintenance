<?php
namespace App\Services\MaintenanceScheduleService;


use App\Exceptions\CustomException;
use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Notification\BroadcastBackgroundNotification;
use App\Libraries\Pusher;
use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Models\MaintenanceTitle;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Models\TechnicianWhoInChargeOfMaintenance;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class UpdateMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $maintenance_schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);

        if (!in_array($maintenance_schedule->status,[1,4])) {
            throw new CustomException('Maintenance hanya bisa di-update ketika status tunda dan baru');
        }

        $this->changeDatetimeNotification($dto, $maintenance_schedule);

        $maintenance_schedule->maintenance_title_id = $dto['maintenance_title_id'] ?? $maintenance_schedule->maintenance_title_id;
        $maintenance_schedule->manager_id = $dto['manager_id'] ?? $maintenance_schedule->manager_id;
        $maintenance_schedule->site_id = $dto['site_id'] ?? $maintenance_schedule->site_id ;
        $maintenance_schedule->maintenance_type_id = $dto['maintenance_type_id'] ?? $maintenance_schedule->maintenance_type_id;
        $maintenance_schedule->site_name = $dto['site_name'] ?? $maintenance_schedule->site_name;
        $maintenance_schedule->site_address = $dto['site_address'] ?? $maintenance_schedule->site_address;
        $maintenance_schedule->datetime = $dto['datetime'] ?? $maintenance_schedule->datetime;

        // new
        foreach ($maintenance_schedule->maintenanceAsset as $index => $item) {
            $item->technician_id =  $dto['technician_id'] ??  $item->technician_id ;
            $this->prepareAuditUpdate($item);
            $item->save();

            $this->prepareAuditUpdate($maintenance_schedule);

            if ($maintenance_schedule->status == 4) {
                $maintenance_schedule->status = 2;
                $item->maintenance_asset_status_id = 2;
                $item->save();
            }

        }

        // // old
        // //update maintenance asset technician
        // $maintenance_schedule->maintenanceAsset[0]->technician_id =  $dto['technician_id'] ??  $maintenance_schedule->maintenanceAsset[0]->technician_id ;
        // $this->prepareAuditUpdate($maintenance_schedule->maintenanceAsset[0]);
        // $maintenance_schedule->maintenanceAsset[0]->save();

        // $this->prepareAuditUpdate($maintenance_schedule);

        // if ($maintenance_schedule->status == 4) {
        //     $maintenance_schedule->status = 2;
        //     $maintenance_schedule->maintenanceAsset[0]->maintenance_asset_status_id = 2;
        //     $maintenance_schedule->maintenanceAsset[0]->save();
        // }

        $maintenance_schedule->save();

        $this->results['message'] = "Maintenance schedule successfully updated";
        $this->results['data'] = $maintenance_schedule;
    }

    public function prepare ($dto) {

        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);



        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $site = Site::find($dto['site_id']);
            $dto['site_name'] = $site->name;
            $dto['site_address'] = $site->address;
        }

        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        if (isset($dto['technician_uuid'])) {
            $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        }

        if (isset($dto['maintenance_title_uuid'])) {
            $dto['maintenance_title_id'] = $this->findIdByUuid(MaintenanceTitle::query(), $dto['maintenance_title_uuid']);
        }

        return $dto;
    }

    public function rules ($dto) {
        $rules = [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')],
            'datetime' => ['required'],
        ];

        return $rules;
    }

    public function messages ($dtos) {
        return [
            'site_uuid.required' => 'site required',
        ];
    }

    private function changeDatetimeNotification ($dto,$maintenance_schedule) {
        $maintenance_type = $maintenance_schedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';
        $siteName = $maintenance_schedule->site->name;
        $siteAssetName = $maintenance_schedule->maintenanceAsset[0]->siteAsset->name;
        $time = $maintenance_schedule->datetime;

        if ($dto['datetime'] != $maintenance_schedule->datetime) {
            if ($maintenance_schedule->maintenanceAsset[0]->technician_id != null) {
                // BroadcastBackgroundNotification::dispatch([
                // 'uuid' => $maintenance_schedule->maintenanceAsset[0]->technician->uuid ,
                // 'notification' => [
                //     "user_id" => $maintenance_schedule->maintenanceAsset[0]->technician_id ,
                //     "source_id" => $maintenance_schedule->maintenance_type_id,
                //     "notification_type_id" => 3,
                //     "is_pending" => false,
                //     "data" => json_encode([
                //         'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                //     ]),
                //     "title" => "Perubahan Jadwal",
                //     "text" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                //     // "text" => json_encode([
                //     //     "code" => 7 ,
                //     //     "type" => $maintenance_schedule->maintenance_type_id,
                //     //     "date_time" => $maintenance_schedule->datetime,
                //     //     "site_name" => $maintenance_schedule->site->name,
                //     //     "site_asset_name" => $maintenance_schedule->maintenanceAsset[0]->siteAsset->name,
                //     //     "user" => null
                //     //     ])
                //     ],
                // ]);

                BroadcastFCMNotification::dispatch([
                    "topic" => $maintenance_schedule->maintenanceAsset[0]->technician->uuid ,
                    "data" => [
                        "title" => "Perubahan Jadwal",
                        "body" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                    ],
                    "other_config" => [
                        "user_id" => $maintenance_schedule->maintenanceAsset[0]->technician_id ,
                        "source_id" => $maintenance_schedule->maintenance_type_id,
                        "notification_type_id" => 3,
                        "is_pending" => false,
                        "data" => json_encode([
                            'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                        ]),
                        "title" => "Perubahan Jadwal",
                        "text" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                    ]
                ]);

            } else {
                foreach ($maintenance_schedule->technicianWhoInChargeOfMaintenance as $row) {
                    // BroadcastBackgroundNotification::dispatch([
                    // 'uuid' => $row->technician->uuid,
                    // 'notification' => [
                    //     "user_id" => $row->technician_id,
                    //     "source_id" => $maintenance_schedule->maintenance_type_id,
                    //     "notification_type_id" => 3,
                    //     "is_pending" => false,
                    //     "data" => json_encode([
                    //         'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                    //     ]),
                    //     "title" => "Perubahan Jadwal",
                    //     "text" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                    //     // "text" => json_encode([
                    //     //     "code" => 7 ,
                    //     //     "type" => $maintenance_schedule->maintenance_type_id,
                    //     //     "date_time" => $maintenance_schedule->datetime,
                    //     //     "site_name" => $maintenance_schedule->site->name,
                    //     //     "site_asset_name" => $maintenance_schedule->maintenanceAsset[0]->siteAsset->name,
                    //     //     "user" => null
                    //     //     ])
                    //     ],
                    // ]);

                    BroadcastFCMNotification::dispatch([
                        "topic" => $row->technician->uuid,
                        "data" => [
                            "title" => "Perubahan Jadwal",
                            "text" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                        ],
                        "other_config" => [
                            "user_id" => $row->technician_id,
                            "source_id" => $maintenance_schedule->maintenance_type_id,
                            "notification_type_id" => 3,
                            "is_pending" => false,
                            "data" => json_encode([
                                'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                            ]),
                            "title" => "Perubahan Jadwal",
                            "text" => "Maintenance $maintenance_type untuk asset $siteAssetName di $siteName berubah jadwal ke waktu " . Carbon::parse($time)->addHours(7)->format('d/m/Y H:i:s')
                        ]
                    ]);
                }
            }
        }
    }
}
