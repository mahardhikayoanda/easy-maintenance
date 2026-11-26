<?php

namespace App\Http\Requests\User;

use App\Helpers\FormRequest;
use App\Models\Role;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;

class UpdateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return have_permission('user_edit');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $user_uuid = request()->route()->parameter('user');
        $role_uuid =  (isset(request()->role)) ? Role::where('id', 2)->where('deleted_at', null)->first()->uuid : 0;
        return [
            'name' => ['required','min:2'],
            'image' => ['nullable', 'mimes:jpg,jpeg,png','max:2000'],
            'email' => ['required','email', new UniqueData('users','email', $user_uuid)],
            'phone_number' => ['required', new UniqueData('users','phone_number', $user_uuid)],
            'role' => ['nullable', new ExistsUuid('roles')],
            'new_password' => ['nullable','confirmed'],
            // 'asset_category_uuid' => [ "required_if:role,==,$role_uuid","array" ],
            // "asset_category_uuid.*" => [ "uuid",new ExistsUuid('asset_categories') ]
        ];
    }
}
