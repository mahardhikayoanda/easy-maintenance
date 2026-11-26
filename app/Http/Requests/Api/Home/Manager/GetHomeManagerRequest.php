<?php

namespace App\Http\Requests\Api\Home\Manager;

use App\Helpers\FormRequestApi;
use App\Models\Site;
use App\Rules\ExistsUuid;

class GetHomeManagerRequest extends FormRequestApi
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
            'site_uuid' => $this->site_uuid,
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
            'site_uuid' => ['required', 'uuid', new ExistsUuid(new Site)],
        ];
    }

    public function messages()
    {
        return [
            'site_uuid.required' => "Site must be selected"
        ];
    }
}