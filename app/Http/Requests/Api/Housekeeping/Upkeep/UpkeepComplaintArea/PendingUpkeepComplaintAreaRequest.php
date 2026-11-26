<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepComplaintArea;

use App\Helpers\FormRequestApi;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class PendingUpkeepComplaintAreaRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('upkeep_complaint_area_pending')
        or Auth::user()->userRole->role_id == 8;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'upkeep_schedule_uuid' => $this->uuid,
            'upkeep_schedule_area_uuid' => $this->upkeep_schedule_area_uuid,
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
            'upkeep_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new UpkeepSchedule())],
            'upkeep_schedule_area_uuid' => ['required', 'uuid', new ExistsUuid(new UpkeepScheduleArea())]
        ];
    }

}
