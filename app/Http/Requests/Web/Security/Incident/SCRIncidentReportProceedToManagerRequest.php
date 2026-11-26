<?php

namespace App\Http\Requests\Web\Security\Incident;

use App\Helpers\FormRequestApi;
use App\Models\Security\Incident\SCRIncidentReport;
use App\Models\User;
use App\Rules\ExistsUuid;

class SCRIncidentReportProceedToManagerRequest extends FormRequestApi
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