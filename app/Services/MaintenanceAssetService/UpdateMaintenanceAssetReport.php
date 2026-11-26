<?php

namespace App\Services\MaintenanceAssetService;

use App\Models\User;
use App\Libraries\Pusher;
use App\Rules\ExistsUuid;
use App\Models\FileStorage;
use App\Models\MaintenanceAsset;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Exceptions\CustomException;
use App\Jobs\FCM\BroadcastFCMNotification;
use App\Jobs\Notification\BroadcastBackgroundNotification;
use App\Jobs\MaintenanceAsset\FinishMaintenanceAssetIfNotApproveIn48Hour;
use App\Jobs\SendWA;
use App\Models\MaintenanceAssetReport;
use App\Models\MaintenanceAssetReportImage;
use App\Models\MaintenanceSchedule;

class UpdateMaintenanceAssetReport extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_asset = MaintenanceAsset::find($dto['maintenance_asset_id']);
        $maintenance_asset->remark = $dto['remark'] ?? $maintenance_asset->remark;
        $maintenance_asset->pending_remark = $dto['pending_remark'] ?? $maintenance_asset->pending_remark;
        $maintenance_asset->reject_remark = $dto['reject_remark'] ?? $maintenance_asset->reject_remark;
        $maintenance_asset->maintenance_asset_status_id = $dto['status_id'];
        $maintenance_asset->approved_by = $dto['approved_by'] ?? $maintenance_asset->approved_by;
        $maintenance_asset->rejected_by = $dto['rejected_by'] ?? $maintenance_asset->rejected_by;



        $this->prepareAuditUpdate($maintenance_asset);
        $maintenance_asset->save();

        $reject_pending = $dto['reject_pending'] ?? null;

        switch ($dto['status_id']) {
                //Approval Maintenance
            case 3:
                $this->requestApprovalMaintenaceAsset($maintenance_asset, $dto);
                break;
                //Pending Maintenance Asset
            case 4:
                $this->pendingMaintenanceAsset($maintenance_asset, $reject_pending, $dto);
                break;
                //Finish Maintenance Asset
            case 5:
                $this->finishMaintenanceAsset($maintenance_asset);
                break;
        }

        // update maintenance report data
        if (isset($dto['reports'])) {
            foreach ($dto['reports'] as $index => $row) {
                $maintenance_asset_report = MaintenanceAssetReport::find($row['maintenance_asset_report_id']);
                $maintenance_asset_report->remark_before_maintenance = $row['remark_before_maintenance'];
                $maintenance_asset_report->remark_after_maintenance = $row['remark_after_maintenance'];

                $this->prepareAuditUpdate($maintenance_asset_report);
                $maintenance_asset_report->save();

                if (isset($row['photo_before_maintenance_ids']))
                    $this->addReportImages($row['photo_before_maintenance_ids'], 1, $maintenance_asset_report->id);
                if (isset($row['photo_after_maintenance_ids']))
                    $this->addReportImages($row['photo_after_maintenance_ids'], 2, $maintenance_asset_report->id);
            }
        }

        $this->results['data'] = $maintenance_asset;
        $this->results['message'] = 'Maintenance asset report successfully updated';
    }

    private function requestApprovalMaintenaceAsset($maintenance_asset, $dto)
    {
        // update: teknisi yang bisa update maintenance aset hanya teknisi yang start schedule
        if ($maintenance_asset->technician_id != $dto['technician_id']){
            throw new CustomException('Hanya bisa dimulai oleh teknisi yang memulai jadwal maintenance.');
        }

        // apabila auto approve langsung selesai
        if (!$maintenance_asset->siteAsset->site->is_auto_approve) {
            $maintenance_asset->finish_at = now()->timestamp;
            // $maintenance_asset->maintenanceSchedule->status = 3;
            // $this->prepareAuditUpdate($maintenance_asset->maintenanceSchedule);
            // $maintenance_asset->maintenanceSchedule->save();
            $maintenance_asset->save();

            FinishMaintenanceAssetIfNotApproveIn48Hour::dispatch([
                'maintenance_asset_uuid' => $maintenance_asset->uuid
            ])->delay(now()->addHours(48));

            $manager = User::where('deleted_at', null)->where('id', $maintenance_asset->maintenanceSchedule->manager_id)->first();
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $manager->uuid,
                'site_uuid' => $maintenance_asset->maintenanceSchedule->site->uuid
            ])['data'];

            if ($manager != null and $can_receive_notification) {
                $tec = auth()->user()->name;
                $siteName = $maintenance_asset->maintenanceSchedule->site->name;
                $siteAssetName = $maintenance_asset->siteAsset->name;
                $maintenance_type = $maintenance_asset->maintenanceSchedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';
                $type_message = $maintenance_asset->maintenanceSchedule->maintenance_type_id == 1 ? "Jadwal Perawatan" : "Komplain";
                SendWA::dispatch([
                    'phone_number' => $manager->phone_number,
                    'message' => "$type_message Selesai," . $maintenance_asset->maintenanceSchedule->site->name . " - " . $maintenance_asset->siteAsset->name . ", " . carbon_parse((int) $maintenance_asset->maintenanceSchedule->datetime)->addHours(7)->format('d/m/Y H:i:s') . " \n".
                    "Periksa hasil Pekerjaan."
                ]);

                // BroadcastBackgroundNotification::dispatch([
                //     'uuid' => $maintenance_asset->maintenanceSchedule->manager->uuid,
                //     'notification' => [
                //         "user_id" => $maintenance_asset->maintenanceSchedule->manager_id,
                //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                //         "is_pending" => false,
                //         "data" => json_encode([
                //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                //         ]),
                //         "title" => "Request Approval",
                //         'text' => "Approval Request $maintenance_type oleh $tec untuk Aset $siteAssetName di $siteName"
                //         // "text" => json_encode([
                //         //     "code" => 4,
                //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
                //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
                //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
                //         //     "user" => null
                //         // ])
                //     ],
                // ]);

                BroadcastFCMNotification::dispatch([
                    "topic" => $maintenance_asset->maintenanceSchedule->manager->uuid,
                    "data" => [
                        "title" => "Request Approval",
                        "body" => "Approval Request $maintenance_type oleh $tec untuk Aset $siteAssetName di $siteName"
                    ],
                    "other_config" => [
                        "user_id" => $maintenance_asset->maintenanceSchedule->manager_id,
                        "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "is_pending" => false,
                        "data" => json_encode([
                            'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                        ]),
                        "title" => "Request Approval",
                        'text' => "Approval Request $maintenance_type oleh $tec untuk Aset $siteAssetName di $siteName"
                    ]
                ]);
            }

            // store technician to TechniciaOnAssetMaintenance
            if (isset($maintenance_asset->technicianOnAssetMaintenance)){
                $maintenance_asset->technicianOnAssetMaintenance()->delete();
            }
            
            foreach ($dto['technician_uuids'] as $uuid){
                app('AddTechnicianOnMaintenanceAsset')->execute([
                    'technician_uuid' => $uuid,
                    'maintenance_asset_uuid' => $maintenance_asset['uuid']
                ], true);
            }

        } else {

            // $maintenance_asset->finish_at = now()->timestamp;
            // $maintenance_asset->maintenanceSchedule->status = 3;
            // $this->prepareAuditUpdate($maintenance_asset->maintenanceSchedule);
            // $maintenance_asset->maintenanceSchedule->save();
            // $maintenance_asset->save();

            // // jika ini asset terakhir yang request approval di satu schedule, maka semua asset dan schedule nya akan selesai
            // $mt_schedule = MaintenanceSchedule::where('id', $maintenance_asset->maintenance_schedule_id)->first();
            // $asset_status_ids = $mt_schedule->maintenanceAsset->whereNotIn('id', $maintenance_asset->id)->pluck('maintenance_asset_status_id')->toArray();

            // if (!array_intersect([1,2,4,5], $asset_status_ids)){
            //     foreach ($mt_schedule->maintenanceAsset as $item) {
            //         $item->finish_at = now()->timestamp;
            //         $item->maintenance_asset_status_id = 5;
            //         $item->save();
            //         $this->finishMaintenanceAsset($item);
            //     }
            // }

            // $maintenance_asset->finish_at = now()->timestamp;
            // $maintenance_asset->maintenance_asset_status_id = 5;
            // $maintenance_asset->save();
            // $this->finishMaintenanceAsset($maintenance_asset);
        }
        ////
    }

    private function pendingMaintenanceAsset($maintenance_asset, $reject_pending = null, $dto)
    {
        // // update: pending asset tidak otomatis pending schedule
        // $maintenance_asset->maintenanceSchedule->is_pending = true;
        // $maintenance_asset->maintenanceSchedule->status = 4;
        // $this->prepareAuditUpdate($maintenance_asset->maintenanceSchedule);
        // $maintenance_asset->maintenanceSchedule->save();

        $user = auth()->user()->name;
        $siteName = $maintenance_asset->maintenanceSchedule->site->name;
        $siteAssetName = $maintenance_asset->siteAsset->name;
        $maintenance_type = $maintenance_asset->maintenanceSchedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';

        if ($reject_pending === null) {
            // BroadcastBackgroundNotification::dispatch([
            //     'uuid' => $maintenance_asset->technician->uuid,
            //     'notification' => [
            //         "user_id" => $maintenance_asset->technician_id,
            //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "is_pending" => true,
            //         "data" => json_encode([
            //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
            //         ]),
            //         "title" => "Maintenance Tunda",
            //         'text' => "	⁠Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
            //         // "text" => json_encode([
            //         //     "code" => 3,
            //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
            //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
            //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
            //         //     "user" => null
            //         // ])
            //     ],
            // ]);

            // update: teknisi yang bisa update maintenance aset hanya teknisi yang start schedule
            if (isset($dto['technician_id']) and ($maintenance_asset->technician_id != $dto['technician_id'])){
                throw new CustomException('Hanya bisa ditunda oleh teknisi yang memulai jadwal maintenance.');
            }

            // update: broadcast untuk semua teknisi yang ada di technician on asset maintenance
            foreach ($maintenance_asset->technicianOnAssetMaintenance as $item) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $item->technician->uuid,
                    "data" => [
                        "title" => "Maintenance Tunda",
                        "body" => "Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
                    ],
                    "other_config" => [
                        "user_id" => $maintenance_asset->technician_id,
                        "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "is_pending" => true,
                        "data" => json_encode([
                            'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                        ]),
                        "title" => "Maintenance Tunda",
                        'text' => "Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
                    ]
                ]);
            }
            

            foreach ($maintenance_asset->maintenanceSchedule->site->managerIsInChargeOfSite as $row) {
                $manager = User::where('deleted_at', null)->where('id', $row->manager_id)->first();
                $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                    'user_uuid' => $manager->uuid,
                    'site_uuid' => $maintenance_asset->maintenanceSchedule->site->uuid
                ])['data'];

                if ($manager != null and $can_receive_notification) {
                    $type_message = $maintenance_asset->maintenanceSchedule->maintenance_type_id == 1 ? "Jadwal Perawatan" : "Komplain";
                    SendWA::dispatch([
                        'phone_number' => $manager->phone_number,
                        'message' => "$type_message Ditunda," . $maintenance_asset->maintenanceSchedule->site->name . " - " . $maintenance_asset->siteAsset->name . ", " . carbon_parse((int) $maintenance_asset->maintenanceSchedule->datetime)->addHours(7)->format('d/m/Y H:i:s')
                    ]);
                    // BroadcastBackgroundNotification::dispatch([
                    //     'uuid' => $row->manager->uuid,
                    //     'notification' => [
                    //         "user_id" => $row->manager_id,
                    //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    //         "is_pending" => true,
                    //         "data" => json_encode([
                    //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                    //         ]),
                    //         "title" => "Maintenance Tunda",
                    //         'text' => "	⁠Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
                    //         // "text" => json_encode([
                    //         //     "code" => 3,
                    //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
                    //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
                    //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
                    //         //     "user" => null
                    //         // ])
                    //     ],
                    // ]);

                    BroadcastFCMNotification::dispatch([
                        "topic" => $row->manager->uuid,
                        "data" => [
                            "title" => "Maintenance Tunda",
                            "body" => "Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
                        ],
                        "other_config" => [
                            "user_id" => $row->manager_id,
                            "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                            "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                            "is_pending" => true,
                            "data" => json_encode([
                                'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                            ]),
                            "title" => "Maintenance Tunda",
                            'text' => "Maintenance $maintenance_type ditunda oleh $user untuk Aset $siteAssetName di $siteName"
                        ]
                    ]);
                }
            }

        } else {
            $maintenance_asset->rejected_at = now()->timestamp;
            $maintenance_asset->rejected_by = $dto['rejected_by'];
            $maintenance_asset->reject_remark = $dto['reject_remark'];
            $maintenance_asset->save();
            // BroadcastBackgroundNotification::dispatch([
            //     'uuid' => $maintenance_asset->technician->uuid,
            //     'notification' => [
            //         "user_id" => $maintenance_asset->technician_id,
            //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "is_pending" => false,
            //         "data" => json_encode([
            //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
            //         ]),
            //         "title" => "⁠Maintenance Report Rejected",
            //         'text' => "	⁠Maintenance $maintenance_type ditolak oleh $user untuk Aset $siteAssetName di $siteName"
            //         // "text" => json_encode([
            //         //     "code" => 6,
            //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
            //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
            //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
            //         //     "user" => null
            //         // ])
            //     ],
            // ]);

            // update: broadcast untuk semua teknisi yang ada di technician on asset maintenance
            foreach ($maintenance_asset->technicianOnAssetMaintenance as $item) {
                BroadcastFCMNotification::dispatch([
                    "topic" => $item->technician->uuid,
                    "data" => [
                        "title" => "Maintenance Report Rejected",
                        "body" => "Maintenance $maintenance_type ditolak oleh $user untuk Aset $siteAssetName di $siteName"
                    ],
                    "other_config" => [
                        "user_id" => $maintenance_asset->technician_id,
                        "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                        "is_pending" => false,
                        "data" => json_encode([
                            'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                        ]),
                        "title" => "Maintenance Report Rejected",
                        'text' => "Maintenance $maintenance_type ditolak oleh $user untuk Aset $siteAssetName di $siteName"
                    ]
                ]);
            }
        }
    }

    private function finishMaintenanceAsset($maintenance_asset)
    {
        $maintenance_asset->approved_at = now()->timestamp;
        // $maintenance_asset->maintenanceSchedule->status = 5;
        // $this->prepareAuditUpdate($maintenance_asset->maintenanceSchedule);
        $this->prepareAuditUpdate($maintenance_asset);
        $maintenance_asset->save();
        // $maintenance_asset->maintenanceSchedule->save();

        $siteName = $maintenance_asset->maintenanceSchedule->site->name;
        $siteAssetName = $maintenance_asset->siteAsset->name;
        $maintenance_type = $maintenance_asset->maintenanceSchedule->maintenance_type_id == 1 ? 'terjadwal' : 'komplain';

        // BroadcastBackgroundNotification::dispatch([
        //     'uuid' => $maintenance_asset->technician->uuid,
        //     'notification' => [
        //         "user_id" => $maintenance_asset->technician_id,
        //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
        //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
        //         "is_pending" => false,
        //         "data" => json_encode([
        //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
        //         ]),
        //         "title" => "⁠Maintenance Report Accepted",
        //         'text' => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"
        //         // "text" => json_encode([
        //         //     "code" => 5,
        //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
        //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
        //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
        //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
        //         //     "user" => null
        //         // ])
        //     ],
        // ]);

        // update: broadcast untuk semua teknisi yang ada di technician on asset maintenance
        foreach ($maintenance_asset->technicianOnAssetMaintenance as $item) {
            BroadcastFCMNotification::dispatch([
                "topic" => $item->technician->uuid,
                "data" => [
                    "title" => "Maintenance Report Accepted",
                    "body" => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"
                ],
                "other_config" => [
                    "user_id" => $maintenance_asset->technician_id,
                    "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    "is_pending" => false,
                    "data" => json_encode([
                        'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                    ]),
                    "title" => "Maintenance Report Accepted",
                    'text' => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"
                ]
            ]);
        }


        foreach ($maintenance_asset->maintenanceSchedule->site->managerIsInChargeOfSite as $row) {

            // BroadcastBackgroundNotification::dispatch([
            //     'uuid' => $row->manager->uuid,
            //     'notification' => [
            //         "user_id" => $row->manager_id,
            //         "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         "is_pending" => false,
            //         "data" => json_encode([
            //             'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
            //         ]),
            //         "title" => "Maintenance Selesai",
            //         'text' => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"

            //         // "text" => json_encode([
            //         //     "code" => 5,
            //         //     "type" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
            //         //     "date_time" => $maintenance_asset->maintenanceSchedule->datetime,
            //         //     "site_name" => $maintenance_asset->maintenanceSchedule->site->name,
            //         //     "site_asset_name" => $maintenance_asset->siteAsset->name,
            //         //     "user" => null
            //         // ])
            //     ],
            // ]);

            BroadcastFCMNotification::dispatch([
                "topic" => $row->manager->uuid,
                "data" => [
                    "title" => "Maintenance Selesai",
                    "body" => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"
                ],
                "other_config" => [
                    "user_id" => $row->manager_id,
                    "source_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    "notification_type_id" => $maintenance_asset->maintenanceSchedule->maintenance_type_id,
                    "is_pending" => false,
                    "data" => json_encode([
                        'maintenance_asset_uuid' => $maintenance_asset->siteAsset->uuid
                    ]),
                    "title" => "Maintenance Selesai",
                    'text' => "Maintenance $maintenance_type report diterima untuk Aset $siteAssetName di $siteName"
                ]
            ]);
        }
    }

    public function prepare($dto)
    {

        $dto['maintenance_asset_id'] = $this->findIdByUuid(MaintenanceAsset::query(), $dto['maintenance_asset_uuid']);
        $dto['maintenance_asset'] = MaintenanceAsset::find($dto['maintenance_asset_id']);

        if ($dto['maintenance_asset']->maintenance_asset_status_id == 5) {
            throw new CustomException("Maintenance asset already finish", 500);
        }

        if (isset($dto['technicians']) and $dto['technicians'] != ''){
            // update: untuk terima inputan multiple technician yang ngerjain asset
            $dto['technician_uuids'] = explode(',', $dto['technicians']);
        }

        if (isset($dto['reports'])) {
            foreach ($dto['reports'] as $index => $row) {
                $maintenance_asset_report_id = $this->findIdByUuid(MaintenanceAssetReport::query(), $row['maintenance_asset_report_uuid']);
                if (MaintenanceAssetReport::find($maintenance_asset_report_id)->maintenance_asset_id != $dto['maintenance_asset_id']) {
                    throw new CustomException('Report not found', 400);
                }

                $dto['reports'][$index]['maintenance_asset_report_id'] =  $maintenance_asset_report_id;

                if (isset($row['photo_before_maintenance'])) {
                    $photo_before_maintenance = explode(",", $row['photo_before_maintenance']);
                    foreach ($photo_before_maintenance as $index2 => $row2) {
                        $photo_id = $this->findIdByUuid(FileStorage::query(), $row2);
                        $dto['reports'][$index]['photo_before_maintenance_ids'][$index2] = $photo_id;
                    }
                }

                if (isset($row['photo_after_maintenance'])) {
                    $photo_after_maintenance = explode(",", $row['photo_after_maintenance']);
                    foreach ($photo_after_maintenance as $index3 => $row3) {
                        $photo_id = $this->findIdByUuid(FileStorage::query(), $row3);
                        $dto['reports'][$index]['photo_after_maintenance_ids'][$index3] = $photo_id;
                    }
                }

            }
        }
        return $dto;
    }

    public function rules($dto)
    {

        $maintenance_asset = app('GetMaintenanceAsset')->execute([
            'maintenance_asset_uuid' => $dto['maintenance_asset_uuid']
        ])['data'];

        $is_report_nullable = ($maintenance_asset->siteAsset->site->is_report_nullable) ? 'nullable' : 'required';
        return [
            'maintenance_asset_uuid' => ["uuid", "required", new ExistsUuid('maintenance_assets')],
            "remark" => 'nullable',
            // "pending_remark" => "required_if:status_id,==,4",
            "status_id" => ["required", "in:3,4,5"],
            "reports" => ['nullable', 'array'],
            "reports.*.maintenance_asset_report_uuid" => ['uuid', new ExistsUuid(new MaintenanceAssetReport())],
            "reports.*.remark_before_maintenance" => ['nullable'],
            "reports.*.remark_after_maintenance" => ['nullable'],
            "reports.*.photo_before_maintenance" => [$is_report_nullable, new ExistsUuid(new FileStorage())],
            "reports.*.photo_after_maintenance" => [$is_report_nullable, new ExistsUuid(new FileStorage())],
        ];
    }

    private function addReportImages($data, $type, $maintenance_asset_report_id)
    {

        foreach ($data as $index => $row) {
            $file_storage = FileStorage::find($row);
            if ($file_storage != null) {
                $file_storage->update([
                    'is_used' => 1
                ]);
                $maintenance_asset_report_image = new MaintenanceAssetReportImage;
                $maintenance_asset_report_image->maintenance_asset_report_id = $maintenance_asset_report_id;
                $maintenance_asset_report_image->photo_id = $row;
                $maintenance_asset_report_image->type = $type;

                $this->prepareAuditActive($maintenance_asset_report_image);
                $this->prepareAuditInsert($maintenance_asset_report_image);
                $maintenance_asset_report_image->save();
            }
        }
    }
}
