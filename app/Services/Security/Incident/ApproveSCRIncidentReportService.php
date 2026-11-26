<?php
namespace App\Services\Security\Incident;

use App\Models\IncidentReport;
use App\Models\Security\Incident\SCRIncidentReport;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ApproveSCRIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = SCRIncidentReport::find($dto['scr_incident_report_id']);

        $incident_report->manager_id = $dto['manager_id'];
        $incident_report->is_approve = true;
        $incident_report->approved_at = now()->format('U');

        $this->prepareAuditUpdate($incident_report);

        $incident_report->save();

        $this->results['message'] = "Security Incident report successfully approved";
        $this->results['data'] = $incident_report;
    }

    public function prepare ($dto) {
        $dto['scr_incident_report_id'] = $this->findIdByUuid(SCRIncidentReport::query(), $dto['scr_incident_report_uuid']);
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'scr_incident_report_uuid' => ['required', 'uuid', new ExistsUuid(new SCRIncidentReport)],
            'manager_uuid' => ['required'],
        ];
    }

}
