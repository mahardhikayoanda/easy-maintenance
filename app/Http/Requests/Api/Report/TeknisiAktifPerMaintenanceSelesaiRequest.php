<?php

namespace App\Http\Requests\Api\Report;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class TeknisiAktifPerMaintenanceSelesaiRequest extends FormRequestApi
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
            'year' => ['required_unless:filter_type,day','numeric'],
            'filter_type' => ['required','in:day,month,year'],
            'site_uuid' => ['nullable','uuid', new ExistsUuid('sites')],
            'date_range' => ['required_if:filter_type,==,day'],
            'asset_category_uuid' => ['nullable','uuid', new ExistsUuid('asset_categories')]
        ];
    }
}
