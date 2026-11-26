<?php

namespace App\Http\Requests\MaintenanceSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class FinishMaintenanceScheduleRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return auth()->user()->userRole->role_id == 2;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')],
        ];
    }
}
