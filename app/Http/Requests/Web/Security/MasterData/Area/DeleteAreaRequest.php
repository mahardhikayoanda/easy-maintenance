<?php

namespace App\Http\Requests\Web\Security\MasterData\Area;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAreaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_area_delete');
    }

    public function prepareForValidation()
    {
        $this->merge([
            'area_uuid' => $this->area_uuid,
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
            //
        ];
    }
}
