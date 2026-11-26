<?php

namespace App\Http\Requests\Api\Security\Complaint;

use App\Helpers\FormRequestApi;
use App\Models\Security\Complaint\SCRComplaint;
use App\Models\User;
use App\Rules\ExistsUuid;

class GetSCRComplaintRequest extends FormRequestApi
{
    /**
    * Determine if the user is authorized to make this request.
    *
    * @return bool
    */
      function authorize(): bool
    {
        return have_permission('manager_mobile_access');
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            "manager_uuid" => auth()->user()->uuid,
            'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            "status" => $this->status ?? 2
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'manager_uuid' => ['nullable', 'uuid', new ExistsUuid(new User)],
        ];
    }

}
