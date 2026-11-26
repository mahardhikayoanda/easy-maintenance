<?php

namespace App\Http\Requests\Api\Housekeeping\Incident;

use App\Helpers\FormRequestApi;
use App\Models\FileStorage;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\User;
use App\Rules\ExistsUuid;
use Illuminate\Support\Facades\Auth;

class CreateHSKIncidentReportRequest extends FormRequestApi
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
            'hsk_md_area_uuid' => $this->hsk_md_area_uuid,
            'hsk_md_area_location_uuid' => $this->hsk_md_area_location_uuid,
            'housekeeper_uuid' => Auth::user()->uuid,
            'datetime' => now()->format('U'),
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
            'hsk_md_area_uuid' => ['required', 'uuid', new ExistsUuid(new Area)],
            'hsk_md_area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation)],
            'housekeeper_uuid' => ['required', 'uuid', new ExistsUuid(new User)],
            'datetime' => ['required', 'numeric'],
            'incident' => ['nullable', 'string'],
            'caused' => ['nullable', 'string'],
            'source_of_problem' => ['nullable', 'string'],
            'follow_up' => ['nullable', 'string'],
            'remark' => ['nullable', 'string'],

            'incident_report_images' => ['present', 'array'],
            'incident_report_images.*' => ['required', 'uuid', new ExistsUuid(new FileStorage)]
        ];
    }
}