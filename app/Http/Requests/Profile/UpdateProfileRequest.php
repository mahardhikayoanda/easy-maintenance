<?php

namespace App\Http\Requests\Profile;

use App\Helpers\FormRequest;
use App\Rules\UniqueData;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $user_uuid = auth()->user()->uuid;
        return [
            'name' => ['required','min:2'],
            'image' => ['nullable', 'mimes:jpg,jpeg,png','max:2000'],
            'email' => ['required','email', new UniqueData('users','email', $user_uuid)],
            'phone_number' => ['required', new UniqueData('users','phone_number', $user_uuid)],
            'old_password' => ['nullable'],
            'new_password' => ['required_with:old_password','confirmed'],
        ];
    }
}
