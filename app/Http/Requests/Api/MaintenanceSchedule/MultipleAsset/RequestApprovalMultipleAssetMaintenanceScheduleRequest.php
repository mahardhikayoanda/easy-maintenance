<?php

namespace App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset;

use App\Helpers\FormRequestApi;

class RequestApprovalMultipleAssetMaintenanceScheduleRequest extends FormRequestApi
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
