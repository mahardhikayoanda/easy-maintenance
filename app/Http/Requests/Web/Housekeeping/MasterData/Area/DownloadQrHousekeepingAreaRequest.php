<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\Area;

use App\Models\Housekeeping\MasterData\Area;
use App\Rules\ExistsUuid;
use Illuminate\Foundation\Http\FormRequest;

class DownloadQrHousekeepingAreaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_area_view');
    }

    public function prepareForValidation(): void
    {
        $area = Area::where('deleted_at', null)->where('uuid', $this->area_uuid)->first();

        if (!$area) {
            throw new \Exception("Area not found");
        }

        $this->merge([
            'area_uuid' => $area->uuid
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
            'area_uuid' => ['nullable', 'uuid', new ExistsUuid(new Area())],
        ];
    }

    public function messages(): array
    {
        return [
           
        ];
    }
}
