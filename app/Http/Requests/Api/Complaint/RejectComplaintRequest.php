<?php

namespace App\Http\Requests\Api\Complaint;

use App\Helpers\FormRequestApi;

class RejectComplaintRequest extends FormRequestApi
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
            'reject_reason' => ['required']
        ];
    }


}
