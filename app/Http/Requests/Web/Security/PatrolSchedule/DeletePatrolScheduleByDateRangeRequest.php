<?php

namespace App\Http\Requests\Web\Security\PatrolSchedule;

use App\Helpers\FormRequestApi;

class DeletePatrolScheduleByDateRangeRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return in_array(auth()->user()->userRole->role_id, [1,3]);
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
