<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolComplaintArea;

use App\Helpers\FormRequestApi;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class PendingPatrolComplaintAreaRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('patrol_complaint_area_pending')
        or Auth::user()->userRole->role_id == 7;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'patrol_schedule_uuid' => $this->uuid,
            'patrol_schedule_area_uuid' => $this->patrol_schedule_area_uuid,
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
            'patrol_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new PatrolSchedule())],
            'patrol_schedule_area_uuid' => ['required', 'uuid', new ExistsUuid(new PatrolScheduleArea())]
        ];
    }

}
