<?php

namespace App\Http\Requests\Api\Security\Patrol\PatrolComplaint;

use App\Helpers\FormRequestApi;
use Illuminate\Support\Facades\Auth;

class CreateComplaintPatrolScheduleRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
    public function authorize()
    {
        return have_permission('manager_mobile_access')
        or Auth::user()->userRole->role_id == 7
        or have_permission('patrol_complaint_create');
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'manager_uuid' => $this->manager_uuid ?? Auth::user()->uuid,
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
            'datetime' => ['required','numeric'],
        ];
    }

}
