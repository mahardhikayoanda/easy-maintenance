<?php

namespace App\Http\Requests\Web\Housekeeping\Incident;

use App\Helpers\FormRequestApi;

class GetHSKIncidentReportRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_incident_report_view');
    }

    public function prepareForValidation(): void
    {
        $this->merge([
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
        ];
    }
}