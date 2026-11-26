<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class CheckIfAssetHaveScheduleTechnicianRequest extends FormRequestApi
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

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')],
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')]
        ];
    }

}
