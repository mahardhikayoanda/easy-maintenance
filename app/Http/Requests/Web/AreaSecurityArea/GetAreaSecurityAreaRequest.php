<?php

namespace App\Http\Requests\Web\AreaSecurityArea;

use App\Models\Area;
use App\Rules\ExistsUuid;
use Illuminate\Foundation\Http\FormRequest;

class GetAreaSecurityAreaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('area_security_area_view');
    }

    public function prepareForValidation(): void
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
            'area_uuid' => ['nullable', 'uuid' , new ExistsUuid(new Area)],
        ];
    }
}
