<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaint;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class RequestApprovalUpkeepComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        $housekeeping_uuid = $this->housekeeping_uuid ?? Auth::user()->uuid;
        $housekeeping = User::where('uuid', $housekeeping_uuid)->first();

        // $upkeep_schedule = UpkeepSchedule::where('uuid', $this->upkeep_schedule_uuid)->first();
        // if ($upkeep_schedule->upkeepScheduleAreas[0]->housekeeping_id !== $housekeeping->id){
        //     return false;
        // }


        return have_permission('manager_mobile_access')
        or have_permission('upkeep_complaint_request_approval')
        or Auth::user()->userRole->role_id == 8;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'housekeeping_uuid' => $this->housekeeping_uuid ?? Auth::user()->uuid,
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
