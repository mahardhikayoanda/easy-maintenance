<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaintArea;

use App\Helpers\FormRequestApi;
use Illuminate\Support\Facades\Auth;

class GetUpkeepComplaintAreaDetailRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or Auth::user()->userRole->role_id == 8
        or Auth::user()->userRole->role_id == 2;
    }

    public function prepareForValidation()
    {
        $this->merge([
            'upkeep_schedule_uuid' => $this->uuid,
            'upkeep_schedule_area_uuid' => $this->upkeep_schedule_area_uuid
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
