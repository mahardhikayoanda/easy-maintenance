<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class CreateComplaintMaintenanceScheduleRequest extends FormRequestApi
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
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'problem_note' => ['required'],
            'other_information' => ['nullable'],
            'photo' => ['required'],
        ];
    }

}
