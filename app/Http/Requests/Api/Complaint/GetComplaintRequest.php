<?php

namespace App\Http\Requests\Api\Complaint;

use App\Helpers\FormRequestApi;

class GetComplaintRequest extends FormRequestApi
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

}
