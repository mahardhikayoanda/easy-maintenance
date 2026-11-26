<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;

class GetRecurringMaintenanceScheduleRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or auth()->user()->userRole->role_id == 2;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'maintenance_title_uuid' => $this->maintenance_title_uuid,
            'maintenance_schedule_uuid' => $this->maintenance_schedule_uuid
        ]);
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [];
    }

}
