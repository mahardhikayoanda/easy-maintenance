<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\Area\ListHousekeeping;

use App\Models\Housekeeping\MasterData\Area;
use App\Rules\ExistsUuid;
use Illuminate\Foundation\Http\FormRequest;

class GetAreaHousekeepingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('area_housekeeping_view');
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
