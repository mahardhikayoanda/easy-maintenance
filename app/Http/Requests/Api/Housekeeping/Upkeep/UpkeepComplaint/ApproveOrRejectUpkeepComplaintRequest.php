<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class ApproveOrRejectUpkeepComplaintRequest extends FormRequestApi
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

        // $upkeep_schedule = UpkeepSchedule::where('uuid', $this->upkeep_schedule_uuid)->first();
        // if ($upkeep_schedule->manager_id !== $manager->id){
        //     return false;
        // }

        return have_permission('manager_mobile_access')
        or have_permission('upkeep_complaint_approve_or_reject')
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
            'upkeep_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new UpkeepSchedule())]
        ];
    }

}
