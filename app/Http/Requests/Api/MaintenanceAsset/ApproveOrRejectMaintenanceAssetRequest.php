<?php

namespace App\Http\Requests\Api\MaintenanceAsset;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class ApproveOrRejectMaintenanceAssetRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access');
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            "maintenance_asset_uuid" => ['required','uuid', new ExistsUuid('maintenance_assets')],
            'is_approve' => ['required'],
            'reject_remark' => ['required_if:is_approve,==,false']
        ];
    }

}
