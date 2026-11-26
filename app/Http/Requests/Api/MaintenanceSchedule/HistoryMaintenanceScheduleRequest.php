<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;

class HistoryMaintenanceScheduleRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return in_array(auth()->user()->userRole->role_id, [2,3]);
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
