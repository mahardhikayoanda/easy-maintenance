<?php
namespace App\Services\Security\Incident;

use App\Models\FileStorage;
use App\Models\IncidentReport;
use App\Models\IncidentReportImage;
use App\Models\SiteAsset;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSCRIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $incident_report = IncidentReport::find($dto['incident_report_id']);

        $incident_report->technician_id = $dto['technician_id'] ?? $incident_report->technician_id;
        $incident_report->manager_id = $dto['manager_id'] ?? $incident_report->manager_id;
        $incident_report->site_asset_id = $dto['site_asset_id'] ?? $incident_report->site_asset_id;

        $incident_report->datetime = $dto['datetime'] ?? $incident_report->datetime;
        $incident_report->incident = $dto['incident'] ?? $incident_report->incident;
        $incident_report->caused = $dto['caused'] ?? $incident_report->caused;
        $incident_report->source_of_problem = $dto['source_of_problem'] ?? $incident_report->source_of_problem;
        $incident_report->follow_up = $dto['follow_up'] ?? $incident_report->follow_up;
        $incident_report->remark = $dto['remark'] ?? $incident_report->remark;

        $this->prepareAuditUpdate($incident_report);

        $incident_report->save();

        $old_image_uuids = $incident_report->image->pluck('uuid')->toArray();
        $new_image_uuids = $dto['incident_report_images'];

        $new_images = array_diff($new_image_uuids,$old_image_uuids);
        $delete_images = array_diff($old_image_uuids,$new_image_uuids);

        foreach ($new_images as $new_image ) {
            $image_id = $this->findIdByUuid(FileStorage::query(), $new_image);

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

        foreach ($delete_images as $delete_image) {
            $image_id = $this->findIdByUuid(FileStorage::query(), $delete_image);
            FileStorage::find($image_id)->update([
                'is_used' => false
            ]);

            IncidentReportImage::where('photo_id', $image_id)
            ->where('incident_report_id',$incident_report->id)
            ->delete();
        }

        $this->results['message'] = 'Incident Report Successfully Stored';
        $this->results['data'] = $incident_report;
    }

    public function rules ($dto) {
        return [
            'incident_report_uuid' => ['required', 'uuid', new ExistsUuid('incident_reports')],
            'technician_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'manager_uuid' => ['required', 'uuid', new ExistsUuid('users')],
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
        $dto['incident_report_id'] = $this->findIdByUuid(IncidentReport::query(), $dto['incident_report_uuid']);
        if (isset($dto['technician_uuid']))
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        if (isset($dto['manager_uuid']))
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        if (isset($dto['site_asset_uuid']))
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        return $dto;
    }

}
