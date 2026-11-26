<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsData;
use App\Rules\ExistsUuid;

class EditMaintenanceScheduleRequest extends FormRequestApi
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

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            'datetime' => ['required','numeric'],
            'technician_uuid' => ['required','uuid', new ExistsUuid('users')],
        ];
    }

}
