<?php
namespace App\Services\Housekeeping\Incident;

use App\Models\FileStorage;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = HSKIncidentReport::find($dto['hsk_incident_report_id']);

        foreach ($incident_report->incidentReportImage as $incident_report_image) {
            FileStorage::find($incident_report_image->photo_id)->update([
                'is_used'=>false
            ]);
            $incident_report_image->delete();
        }

        $this->results['message'] = "Housekeeping incident report successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($incident_report, $dto);
    }

    public function prepare ($dto) {
        $dto['hsk_incident_report_id'] = $this->findIdByUuid(HSKIncidentReport::query(), $dto['hsk_incident_report_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'hsk_incident_report_uuid' => ['required', 'uuid', new ExistsUuid(new HSKIncidentReport)]
        ];
    }

}
