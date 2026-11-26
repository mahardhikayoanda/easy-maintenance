<?php
namespace App\Services\Housekeeping\Incident;

use App\Models\FileStorage;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Models\Housekeeping\Incident\HSKIncidentReportImage;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateHSKIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $incident_report = HSKIncidentReport::find($dto['incident_report_id']);

        $incident_report->housekeeper_id = $dto['housekeeper_id'] ?? $incident_report->housekeeper_id;
        $incident_report->manager_id = $dto['manager_id'] ?? $incident_report->manager_id;
        $incident_report->hsk_md_area_id = $dto['hsk_md_area_id'] ?? $incident_report->hsk_md_area_id;
        $incident_report->hsk_md_area_location_id = $dto['hsk_md_area_location_id'] ?? $incident_report->hsk_md_area_location_id;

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

            $incident_report_image = new HSKIncidentReportImage;

            $incident_report_image->hsk_incident_report_id = $incident_report->id;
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

            HSKIncidentReportImage::where('photo_id', $image_id)
            ->where('hsk_incident_report_id',$incident_report->id)
            ->delete();
        }

        $this->results['message'] = 'Incident Report Successfully Stored';
        $this->results['data'] = $incident_report;
    }

    public function rules ($dto) {
        return [
            'incident_report_uuid' => ['required', 'uuid', new ExistsUuid(new HSKIncidentReport)],
            'housekeeper_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
            'manager_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
            'area_uuid' => ['required', 'uuid', new ExistsUuid(new Area)],
            'area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation)],

            'datetime' => ['required','numeric'],
            'incident' => ['nullable'],
            'caused' => ['nullable'],
            'source_of_problem' => ['nullable'],
            'follow_up' => ['nullable'],
            'remark' => ['nullable'],

            'incident_report_images' => ['required','array'],
            'incident_report_images.*' => ['required', 'uuid', new ExistsUuid(new FileStorage)],
        ];
    }

    public function prepare ($dto) {
        $dto['incident_report_id'] = $this->findIdByUuid(HSKIncidentReport::query(), $dto['incident_report_uuid']);
        if (isset($dto['housekeeper_uuid']))
        $dto['housekeeper_id'] = $this->findIdByUuid(User::query(), $dto['housekeeper_uuid']);
        if (isset($dto['manager_uuid']))
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        if (isset($dto['area_uuid']))
        $dto['hsk_md_area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        if (isset($dto['area_location_uuid']))
        $dto['hsk_md_area_location_id'] = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);

        return $dto;
    }

}
