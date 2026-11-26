<?php
namespace App\Services\IncidentReportService;

use App\Jobs\SendWA;
use App\Models\FileStorage;
use App\Models\IncidentReport;
use App\Models\IncidentReportImage;
use App\Models\SiteAsset;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreIncidentReport extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $incident_report = new IncidentReport;

        $incident_report->technician_id = $dto['technician_id'];
        $incident_report->manager_id = $dto['manager_id'] ?? null;
        $incident_report->site_asset_id = $dto['site_asset_id'];

        $incident_report->datetime = $dto['datetime'];
        $incident_report->incident = $dto['incident'];
        $incident_report->caused = $dto['caused'];
        $incident_report->source_of_problem = $dto['source_of_problem'];
        $incident_report->follow_up = $dto['follow_up'];
        $incident_report->remark = $dto['remark'];

        $this->prepareAuditActive($incident_report);
        $this->prepareAuditInsert($incident_report);

        $incident_report->save();

        foreach ($dto['incident_report_images'] as $image_uuid) {
            $image_id = $this->findIdByUuid(FileStorage::query(), $image_uuid);

            FileStorage::find($image_id)->update([
                'is_used' => true
            ]);

            $incident_report_image = new IncidentReportImage;

            $incident_report_image->incident_report_id = $incident_report->id;
            $incident_report_image->photo_id = $image_id;

            $this->prepareAuditActive($incident_report_image);
            $this->prepareAuditInsert($incident_report_image);
            $incident_report_image->save();

        }

        $this->sendNotification($dto);

        $this->results['message'] = 'Incident Report Successfully Stored';
        $this->results['data'] = $incident_report;
    }

    public function sendNotification ($dto) {
        $site_asset = SiteAsset::find($dto['site_asset_id']);
        $list_site_admin = app('ListSiteAdmin')->execute([
            'site_uuid' => $site_asset->site->uuid
        ])['data'];

        foreach ($list_site_admin as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->admin->uuid,
                'site_uuid' => $site_asset->site->uuid
            ])['data'];

            if (isset($row->admin) and $can_receive_notification) {
                SendWA::dispatch([
                    'phone_number' => $row->admin->phone_number,
                    'message' => "Laporan Kejadian Baru, ".$site_asset->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').".
                    Segera Periksa."
                ]);

            }
        }

        $list_site_manager = app('ListSiteManager')->execute([
            'site_uuid' => $site_asset->site->uuid
        ])['data'];

        foreach ($list_site_manager as $row) {
            $can_receive_notification = app('CheckIfUserCanReceiveNotification')->execute([
                'user_uuid' => $row->manager->uuid,
                'site_uuid' => $site_asset->site->uuid
            ])['data'];

            if (isset($row->manager) and $can_receive_notification) {
                SendWA::dispatch([
                    'phone_number' => $row->manager->phone_number,
                    'message' => "Laporan Kejadian Baru, ".$site_asset->name.", ".carbon_parse((int) $dto['datetime'])->addHours(7)->format('d/m/Y H:i:s').".
                    Segera Periksa."
                ]);

            }
        }

    }

    public function rules ($dto) {
        return [
            'technician_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'datetime' => ['required','numeric'],
            'incident' => ['nullable'],
            'caused' => ['nullable'],
            'source_of_problem' => ['nullable'],
            'follow_up' => ['nullable'],
            'remark' => ['nullable'],
            'incident_report_images' => ['required','array'],
            'incident_report_images.*' => ['uuid', new ExistsUuid('file_storages')]
        ];
    }

    public function prepare ($dto) {
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        return $dto;
    }

}
