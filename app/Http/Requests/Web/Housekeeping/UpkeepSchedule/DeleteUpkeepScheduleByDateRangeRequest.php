<?php

namespace App\Http\Requests\Web\Housekeeping\UpkeepSchedule;

use App\Helpers\FormRequestApi;

class DeleteUpkeepScheduleByDateRangeRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('upkeep_schedule_delete');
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


