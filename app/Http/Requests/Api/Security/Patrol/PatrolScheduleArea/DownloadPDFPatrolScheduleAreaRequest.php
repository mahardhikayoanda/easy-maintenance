<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolScheduleArea;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class DownloadPDFPatrolScheduleAreaRequest extends FormRequestApi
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
            'patrol_schedule_uuid' => $this->uuid,
            'patrol_schedule_area_uuid' => $this->patrol_schedule_area_uuid,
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
