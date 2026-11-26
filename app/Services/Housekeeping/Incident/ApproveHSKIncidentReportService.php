<?php
namespace App\Services\Housekeeping\Incident;

use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ApproveHSKIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = HSKIncidentReport::find($dto['hsk_incident_report_id']);

        $incident_report->manager_id = $dto['manager_id'];
        $incident_report->is_approve = true;
        $incident_report->approved_at = now()->format('U');

        $this->prepareAuditUpdate($incident_report);

        $incident_report->save();

        $this->results['message'] = "Incident report successfully approved";
        $this->results['data'] = $incident_report;
    }

    public function prepare ($dto) {
        $dto['hsk_incident_report_id'] = $this->findIdByUuid(HSKIncidentReport::query(), $dto['hsk_incident_report_uuid']);
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'hsk_incident_report_uuid' => ['required', 'uuid', new ExistsUuid(new HSKIncidentReport)],
            'manager_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
        ];
    }
}
