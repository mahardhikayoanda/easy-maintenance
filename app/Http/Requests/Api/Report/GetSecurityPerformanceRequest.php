<?php

namespace App\Http\Requests\Api\Report;

use App\Helpers\FormRequestApi;

class GetSecurityPerformanceRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return auth()->user()->userRole->role_id == 7;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'security_uuid' => $this->security_uuid,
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
