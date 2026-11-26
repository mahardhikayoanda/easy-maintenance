<?php

namespace App\Http\Requests\Api\Attendance;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class DoAbsentRequest extends FormRequestApi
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
        return [];
    }

}
