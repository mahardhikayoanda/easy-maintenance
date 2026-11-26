<?php

namespace App\Http\Requests\Web\Housekeeping\Incident;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Rules\ExistsUuid;

class DownloadHSKIncidentReportRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_incident_report_download');
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'hsk_incident_report_uuid' => $this->hsk_incident_report_uuid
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