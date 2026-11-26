<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolComplaint;

use App\Helpers\FormRequestApi;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class RequestApprovalPatrolComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        $security_uuid = $this->security_uuid ?? Auth::user()->uuid;
        $security = User::where('uuid', $security_uuid)->first();

        // $patrol_schedule = PatrolSchedule::where('uuid', $this->patrol_schedule_uuid)->first();
        // if ($patrol_schedule->patrolScheduleAreas[0]->security_id !== $security->id){
        //     return false;
        // }


        return have_permission('manager_mobile_access')
        or have_permission('patrol_complaint_request_approval')
        or Auth::user()->userRole->role_id == 7;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'security_uuid' => $this->security_uuid ?? Auth::user()->uuid,
        ]);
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
