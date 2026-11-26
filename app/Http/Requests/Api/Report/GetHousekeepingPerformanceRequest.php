<?php

namespace App\Http\Requests\Api\Report;

use App\Helpers\FormRequestApi;

class GetHousekeepingPerformanceRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return auth()->user()->userRole->role_id == 8;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'housekeeping_uuid' => $this->housekeeping_uuid,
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
