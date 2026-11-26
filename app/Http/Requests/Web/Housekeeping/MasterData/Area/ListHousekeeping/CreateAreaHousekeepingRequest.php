<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\Area\ListHousekeeping;

use Illuminate\Foundation\Http\FormRequest;

class CreateAreaHousekeepingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('area_housekeeping_create');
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
