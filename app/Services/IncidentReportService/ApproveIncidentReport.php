<?php
namespace App\Services\IncidentReportService;

use App\Models\FileStorage;
use App\Models\IncidentReport;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ApproveIncidentReport extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $incident_report = IncidentReport::find($dto['incident_report_id']);

        $incident_report->manager_id = $dto['manager_id'];
        $incident_report->is_approve = true;
        $incident_report->approved_at = now()->format('U');

        $this->prepareAuditUpdate($incident_report);

        $incident_report->save();

        $this->results['message'] = "Incident report successfully approved";
        $this->results['data'] = $incident_report;
    }

    public function prepare ($dto) {
        $dto['incident_report_id'] = $this->findIdByUuid(IncidentReport::query(), $dto['incident_report_uuid']);
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'incident_report_uuid' => ['required', 'uuid', new ExistsUuid('incident_reports')],
            'manager_uuid' => ['required'],

        ];
    }

}
