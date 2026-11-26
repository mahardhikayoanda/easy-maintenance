<?php

namespace App\Http\Requests\Api\MaintenanceSchedule;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsData;
use App\Rules\ExistsUuid;

class CreateRecurringMaintenanceScheduleRequest extends FormRequestApi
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
            // 'site_asset_uuid' => ['required_if:qr_string,==,null', 'uuid', new ExistsUuid('site_assets')],
            // 'qr_string' => ['required_if:site_asset_uuid,==,null', new ExistsData('site_assets','qr_string')],
            'datetimes' => ['required','array'],
            'datetimes.*' => ['required','numeric'],
            // 'technicians' => ['required','array'],
            // 'technicians.*' => ['required','uuid', new ExistsUuid('users')],
        ];
    }

}
