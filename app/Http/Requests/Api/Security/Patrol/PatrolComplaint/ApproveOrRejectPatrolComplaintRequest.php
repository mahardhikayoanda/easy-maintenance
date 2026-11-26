<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolComplaint;

use App\Helpers\FormRequestApi;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class ApproveOrRejectPatrolComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        $manager_uuid = $this->manager_uuid ?? Auth::user()->uuid;
        $manager = User::where('uuid', $manager_uuid)->first();

        // $patrol_schedule = PatrolSchedule::where('uuid', $this->patrol_schedule_uuid)->first();
        // if ($patrol_schedule->manager_id !== $manager->id){
        //     return false;
        // }

        return have_permission('manager_mobile_access')
        or have_permission('patrol_complaint_approve_or_reject')
        or Auth::user()->userRole->role_id == 1;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'manager_uuid' => $this->manager_uuid ?? auth()->user()->uuid,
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
