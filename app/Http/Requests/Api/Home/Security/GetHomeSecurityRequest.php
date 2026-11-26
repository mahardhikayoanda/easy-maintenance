<?php

namespace App\Http\Requests\Api\Home\Security;

use App\Helpers\FormRequestApi;
use App\Models\Site;
use App\Rules\ExistsUuid;

class GetHomeSecurityRequest extends FormRequestApi
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function prepareForValidation(): void
    {
        $this->merge([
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
        ];
    }

    public function messages()
    {
        return [
        ];
    }
}