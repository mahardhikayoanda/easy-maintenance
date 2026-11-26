<?php

namespace App\Http\Requests\Api\Security\Patrol;

use App\Helpers\FormRequestApi;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class GetPatrolCounterRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or have_permission('patrol_counter_view')
        or Auth::user()->userRole->role_id == 7;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'user_uuid' => Auth::user()->uuid,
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

        ];
    }

}
