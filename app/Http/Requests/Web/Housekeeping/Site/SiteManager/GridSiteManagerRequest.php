<?php

namespace App\Http\Requests\Web\Housekeeping\Site\SiteManager;

use Illuminate\Foundation\Http\FormRequest;

class GridSiteManagerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_site_manager_add_remove_housekeeping_site_manager');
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
