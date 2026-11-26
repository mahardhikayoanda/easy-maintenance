<?php

namespace App\Http\Requests\Web\Housekeeping\Incident;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Incident\HSKIncidentReport;
use App\Models\User;
use App\Rules\ExistsUuid;

class HSKIncidentReportProceedToManagerRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'manager_uuid' => ['required', 'string', new ExistsUuid(new User())]
        ];
    }
}