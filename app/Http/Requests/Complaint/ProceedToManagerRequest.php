<?php

namespace App\Http\Requests\Complaint;

use App\Helpers\FormRequestApi;
use App\Rules\ExistsUuid;

class ProceedToManagerRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return have_permission('complaint_proceed_to_manager');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'manager_uuid' => ['required', 'uuid', new ExistsUuid('users')],
        ];
    }
}
