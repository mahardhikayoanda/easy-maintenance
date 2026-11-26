<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsData;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class CreateRecurringUpkeepScheduleRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('upkeep_schedule_create');
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'manager_uuid' => $this->manager_uuid ?? Auth::user()->uuid,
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
            'datetimes' => ['required','array'],
            'datetimes.*' => ['required','numeric'],
        ];
    }

}
