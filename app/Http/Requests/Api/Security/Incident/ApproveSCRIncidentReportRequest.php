<?php

namespace App\Http\Requests\Api\Security\Incident;;

use App\Helpers\FormRequestApi;
use App\Models\Security\Incident\SCRIncidentReport;
use App\Rules\ExistsUuid;

class ApproveSCRIncidentReportRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'scr_incident_report_uuid' => $this->scr_incident_report_uuid,
            'manager_uuid' => auth()->user()->uuid
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'scr_incident_report_uuid' => ['required', 'string', new ExistsUuid(new SCRIncidentReport)],
        ];
    }
}