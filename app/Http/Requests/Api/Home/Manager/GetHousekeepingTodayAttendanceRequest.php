<?php

namespace App\Http\Requests\Api\Home\Manager;

use App\Helpers\FormRequestApi;

class GetHousekeepingTodayAttendanceRequest extends FormRequestApi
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
            // 'site_id_in' => auth()->user()->arrayOfSiteAccess(),
            'absent_datetime' => now()->startOfDay()->timestamp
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
        ];
    }
}