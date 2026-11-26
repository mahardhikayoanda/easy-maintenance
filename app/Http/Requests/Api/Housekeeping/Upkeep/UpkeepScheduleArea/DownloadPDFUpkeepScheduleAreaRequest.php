<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class DownloadPDFUpkeepScheduleAreaRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'upkeep_schedule_uuid' => $this->uuid,
            'upkeep_schedule_area_uuid' => $this->upkeep_schedule_area_uuid,
        ]);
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
