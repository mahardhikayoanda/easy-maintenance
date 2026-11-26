<?php
namespace App\Services\IncidentReportService;

use App\Models\FileStorage;
use App\Models\IncidentReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteIncidentReport extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = IncidentReport::find($dto['incident_report_id']);

        foreach ($incident_report->incidentReportImage as $incident_report_image) {
            FileStorage::find($incident_report_image->photo_id)->update([
                'is_used'=>false
            ]);
            $incident_report_image->delete();
        }

        $this->results['message'] = "Incident report successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($incident_report, $dto);
    }

    public function prepare ($dto) {
        $dto['incident_report_id'] = $this->findIdByUuid(IncidentReport::query(), $dto['incident_report_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'incident_report_uuid' => ['required', 'uuid', new ExistsUuid('incident_reports')]
        ];
    }

}
