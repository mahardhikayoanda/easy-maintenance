<?php
namespace App\Services\Security\Incident;

use App\Models\FileStorage;
use App\Models\IncidentReport;
use App\Models\Security\Incident\SCRIncidentReport;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSCRIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = SCRIncidentReport::find($dto['scr_incident_report_id']);

        foreach ($incident_report->incidentReportImage as $incident_report_image) {
            FileStorage::find($incident_report_image->photo_id)->update([
                'is_used'=>false
            ]);
            $incident_report_image->delete();
        }

        $this->results['message'] = "Security incident report successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($incident_report, $dto);
    }

    public function prepare ($dto) {
        $dto['scr_incident_report_id'] = $this->findIdByUuid(SCRIncidentReport::query(), $dto['scr_incident_report_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'scr_incident_report_uuid' => ['required', 'uuid', new ExistsUuid(new SCRIncidentReport)]
        ];
    }

}
