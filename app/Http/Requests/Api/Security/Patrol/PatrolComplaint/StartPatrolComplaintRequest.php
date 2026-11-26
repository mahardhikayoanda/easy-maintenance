<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolComplaint;

use App\Helpers\FormRequestApi;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class StartPatrolComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('patrol_complaint_start')
        or Auth::user()->userRole->role_id == 7;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            'patrol_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new PatrolSchedule())]
        ];
    }

}
