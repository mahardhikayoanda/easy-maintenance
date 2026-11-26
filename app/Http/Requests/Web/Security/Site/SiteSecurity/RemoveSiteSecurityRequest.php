<?php

namespace App\Http\Requests\Web\Security\Site\SiteSecurity;

use Illuminate\Foundation\Http\FormRequest;

class RemoveSiteSecurityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('assign_site_technician_add_remove_site_technician');
    }

    public function prepareForValidation(): void
    {
        $string = $this->route('string');

        if ($string) {
            $data = explode('*', $string);
            
            $this->merge([
                'security_uuid' => $data[0] ?? null,
                'site_uuid' => $data[1] ?? null,
            ]);
        }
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
