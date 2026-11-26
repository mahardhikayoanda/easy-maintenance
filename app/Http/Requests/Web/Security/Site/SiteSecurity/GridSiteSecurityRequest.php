<?php

namespace App\Http\Requests\Web\Security\Site\SiteSecurity;

use Illuminate\Foundation\Http\FormRequest;

class GridSiteSecurityRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('site_security_add_remove_site_security');
    }

    public function prepareForValidation(): void
    {
        // 
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
