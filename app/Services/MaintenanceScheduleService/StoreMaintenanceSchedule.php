<?php
namespace App\Services\MaintenanceScheduleService;

use App\Exceptions\CustomException;
use App\Helpers\Generate;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Notification\BroadcastBackgroundNotification;
use App\Jobs\SendWA;
use App\Libraries\FCM;
use App\Libraries\Pusher;
use App\Libraries\Wablas;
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
use Illuminate\Support\Facades\Auth;

class StoreMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $maintenance_schedule = new MaintenanceSchedule;

        $maintenance_schedule->site_id = $dto['site_id'];
        $maintenance_schedule->maintenance_title_id = $dto['maintenance_title_id'] ?? null;
        $maintenance_schedule->manager_id = $dto['manager_id'] ?? null;
        $maintenance_schedule->maintenance_type_id = $dto['maintenance_type_id'];
        $maintenance_schedule->maintenance_no = $dto['maintenance_no'];
        $maintenance_schedule->site_name = $dto['site_name'];
        $maintenance_schedule->site_address = $dto['site_address'];
        $maintenance_schedule->datetime = $dto['datetime'] ?? null;
        $maintenance_schedule->status = 1;

        $this->prepareAuditInsert($maintenance_schedule);
        $this->prepareAuditActive($maintenance_schedule);

        $maintenance_schedule->save();


        foreach ($dto['site_asset_ids'] as $index => $row) {
            $maintenance_asset = new MaintenanceAsset();
            $maintenance_asset->maintenance_schedule_id = $maintenance_schedule->id;
            $maintenance_asset->site_asset_id = $row;
            $maintenance_asset->maintenance_asset_status_id = 1;
            $this->prepareAuditInsert($maintenance_asset);
            $this->prepareAuditActive($maintenance_asset);

            $maintenance_asset->save();

            // NOTIF
            if ($dto['send_notif'] == true){
                foreach ($maintenance_asset->siteAsset->site->managerIsInChargeOfSite as $index => $row) {
                    $siteName = $maintenance_schedule->site->name;
                    $siteAssetName = $maintenance_schedule->maintenanceAsset[0]->siteAsset->name;
                    $time = Carbon::createFromTimestamp($maintenance_schedule->datetime)->addHours(7)->format('d/m/Y H:i');
                    // BroadcastBackgroundNotification::dispatch([
                    //     'uuid' => $this->findUuidByUid(User::query(), $row->manager_id),
                    //     'notification' => [
                    //         "user_id" => $row->manager_id,
                    //         "source_id" => $dto['maintenance_type_id'],
                    //         "data" => json_encode([
                    //             'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                    //         ]),
                    //         "notification_type_id" => $dto['maintenance_type_id'],
                    //         "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                    //         "text" => "⁠$time untuk Aset $siteAssetName di $siteName"
                    //         // "text" => json_encode([
                    //         //     "code" => 1,
                    //         //     "type" => $dto['maintenance_type_id'],
                    //         //     "date_time" => $maintenance_schedule->datetime,
                    //         //     "site_name" => $maintenance_schedule->site->name,
                    //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
                    //         //     "user" => null
                    //         // ])
                    //     ],
                    // ]);

                    //broadcast for app
                    BroadcastFCMNotification::dispatch([
                        "topic" => $this->findUuidByUid(User::query(), $row->manager_id),
                        "data" => [
                            "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                            "body" => "$time untuk Aset $siteAssetName di $siteName"
                        ],
                        "other_config" => [
                            "user_id" => $row->manager_id,
                            "source_id" => $dto['maintenance_type_id'],
                            "data" => json_encode([
                                'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                            ]),
                            "notification_type_id" => $dto['maintenance_type_id'],
                            "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                            "text" => "$time untuk Aset $siteAssetName di $siteName"
                        ]
                    ]);
                }
            }
            
        }

        if (isset($dto['tehnician_ids'])) {
            foreach ($dto['tehnician_ids'] as $index => $row) {
                $technician = User::where('deleted_at',null)->where('id', $row)->first();
                $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                    'user_uuid' => $technician->uuid,
                    'site_uuid' => $maintenance_schedule->site->uuid
                ])['data'];

                if ($technician != null) {
                    TechnicianWhoInChargeOfMaintenance::insert([
                        'maintenance_schedule_id' => $maintenance_schedule->id,
                        'technician_id' => $row
                    ]);

                    // NOTIF dan WA
                    if ($can_receive_notification) {
                        $siteName = $maintenance_schedule->site->name;
                        $siteAssetName = $maintenance_schedule->maintenanceAsset[0]->siteAsset->name;
                        $time = Carbon::createFromTimestamp($maintenance_schedule->datetime)->addHours(7)->format('d/m/Y H:i');

                        if ($dto['send_notif'] == true) {
                            $type_message = $maintenance_schedule->maintenance_type_id == 1 ? "Jadwal Perawatan" : "Komplain";
                            SendWA::dispatch([
                                'phone_number' => $technician->phone_number,
                                'message' => "$type_message Baru,". $maintenance_schedule->site->name ." - ". $maintenance_asset->siteAsset->name.", " .carbon_parse((int) $maintenance_schedule->datetime)->addHours(7)->format('d/m/Y H:i:s')
                            ]);

                            // BroadcastBackgroundNotification::dispatch([
                            //     'uuid' => $this->findUuidByUid(User::query(), $row),
                            //     'notification' => [
                            //         "user_id" => $row,
                            //         "source_id" => $dto['maintenance_type_id'],
                            //         "data" => json_encode([
                            //             'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                            //         ]),
                            //         "notification_type_id" => $dto['maintenance_type_id'],
                            //         "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                            //         "text" => "⁠$time untuk Aset $siteAssetName di $siteName"
                            //         // "text" => json_encode([
                            //         //     "code" => 1,
                            //         //     "type" => $dto['maintenance_type_id'],
                            //         //     "date_time" => $maintenance_schedule->datetime,
                            //         //     "site_name" => $maintenance_schedule->site->name,
                            //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
                            //         //     "user" => null
                            //         // ])
                            //     ],
                            // ])->delay(now()->addSeconds(3));

                            //broadcast for app
                            BroadcastFCMNotification::dispatch([
                                "topic" => $this->findUuidByUid(User::query(), $row),
                                "data" => [
                                    "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                                    "body" => "$time untuk Aset $siteAssetName di $siteName"
                                ],
                                "other_config" => [
                                    "user_id" => $row,
                                    "source_id" => $dto['maintenance_type_id'],
                                    "data" => json_encode([
                                        'maintenance_schedule_uuid' => $maintenance_schedule->uuid
                                    ]),
                                    "notification_type_id" => $dto['maintenance_type_id'],
                                    "title" => $dto['maintenance_type_id'] == 1 ? "Jadwal Baru" : "Komplain Baru",
                                    "text" => "$time untuk Aset $siteAssetName di $siteName"
                                ]
                            ])->delay(now()->addSeconds(3));
                        }
                    }
                }
            }
        }


        $this->results['message'] = "Maintenance schedule successfully stored";
        $this->results['data'] = $maintenance_schedule;
    }

    public function prepare ($dto) {
        $dto['maintenance_no'] = Generate::generateOrderNumber(MaintenanceSchedule::count()+1,7);

        if (isset($dto['maintenance_title_uuid'])){
            $dto['maintenance_title_id'] = $this->findIdByUuid(MaintenanceTitle::query(), $dto['maintenance_title_uuid']);
        }

        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $site = Site::find($dto['site_id']);
        $dto['site_name'] = $site->name;
        $dto['site_address'] = $site->address;

        if (isset($dto['manager_uuid'])) {
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        }

        $error_message = "";

        foreach ($dto['site_assets'] as $index => $row) {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $row);
            $site_asset = SiteAsset::find($site_asset_id);
            if ($site_asset_id == null or
            $site_asset == null or
            $site_asset->site_id != $dto['site_id']) {
                $error_message .= "Site nomor" . ($index+1) . " tidak ditemukan, ";
            } else {
                $dto['site_asset_ids'][$index] = $site_asset_id;
            }
        }

        if (isset($dto['technicians'])) {
            foreach ($dto['technicians'] as $index => $row) {
                $technician_id = $this->findIdByUuid(User::query(), $row);
                $technician = User::find($technician_id);
                if ($technician_id == null or
                $technician == null or
                $technician->userRole->role_id != 2) {
                    $error_message .= "Teknisi nomor" . ($index+1) . " tidak ditemukan, ";
                } else {
                    $dto['tehnician_ids'][$index] = $technician_id;
                }
            }
        }

        if ($error_message != '') {
            throw new CustomException($error_message, 500);
        }

        return $dto;
    }

    public function rules ($dto) {
        $rules = [
            'site_uuid' => ['required' , 'uuid', new ExistsUuid('sites')],
            'maintenance_type_id' => ['required', 'in:1,2'],
            'site_assets' => ['required' , 'array'],
        ];

        if ($dto['maintenance_type_id'] == 1) {
            $rules['technicians'] = ['required' , 'array'];
        }

        if ($dto['maintenance_type_id'] == 2) {
            $dto['manager_uuid'] = ['required' , 'uuid', new ExistsUuid('users')];
        }

        return $rules;
    }

    public function messages ($dtos) {
        return [
            'site_uuid.required' => 'site required',
        ];
    }

}
