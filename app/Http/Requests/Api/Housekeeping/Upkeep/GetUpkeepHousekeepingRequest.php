<?php

namespace App\Http\Requests\Api\Housekeeping\Upkeep;

use App\Helpers\FormRequestApi;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class GetUpkeepHousekeepingRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('housekeeping_view')
        or Auth::user()->userRole->role_id == 8;
    }

    /**
    * Get the validation rules that apply to the request.
    *
    * @return array
    */
    public function rules()
    {
        return [
            'uuid' => ['nullable', 'uuid', new ExistsUuid(new User())],
        ];
    }

}
