<?php

namespace App\Http\Requests\Api\MaintenanceAsset;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class RequestApprovalMaintenanceAssetRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return auth()->user()->userRole->role_id == 2;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            'maintenance_asset_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_assets')],
        ];
    }

}
