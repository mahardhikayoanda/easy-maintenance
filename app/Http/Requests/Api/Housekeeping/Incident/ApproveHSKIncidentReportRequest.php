<?php

namespace App\Http\Requests\Api\Housekeeping\Incident;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class ApproveHSKIncidentReportRequest extends FormRequestApi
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
            'hsk_incident_report_uuid' => $this->hsk_incident_report_uuid,
            'manager_uuid' => Auth::user()->uuid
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
            'hsk_incident_report_uuid' => ['required', 'string', new ExistsUuid(new HSKIncidentReport)],
        ];
    }
}