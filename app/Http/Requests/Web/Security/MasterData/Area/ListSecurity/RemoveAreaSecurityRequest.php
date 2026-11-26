<?php

namespace App\Http\Requests\Web\Security\MasterData\Area\ListSecurity;

use Illuminate\Foundation\Http\FormRequest;

class RemoveAreaSecurityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('area_security_remove');
    }

    public function prepareForValidation(): void
    {
        $data = json_decode($this->getContent(), true);

        $this->merge($data);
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
}
