<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule;

use App\Helpers\FormRequestApi;
use Illuminate\Support\Facades\Auth;

class GetRecurringUpkeepScheduleRequest extends FormRequestApi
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
        or have_permission('upkeep_schedule_view');
    }

    public function prepareForValidation()
    {
        $this->merge([
            'upkeep_title_uuid' => $this->upkeep_title_uuid,
            'upkeep_schedule_uuid' => $this->upkeep_schedule_uuid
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
