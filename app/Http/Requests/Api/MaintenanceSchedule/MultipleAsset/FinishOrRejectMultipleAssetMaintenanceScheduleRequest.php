<?php

namespace App\Http\Requests\Api\MaintenanceSchedule\MultipleAsset;

use App\Helpers\FormRequestApi;

class FinishOrRejectMultipleAssetMaintenanceScheduleRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access');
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
