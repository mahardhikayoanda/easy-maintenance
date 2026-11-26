<?php

namespace App\Http\Requests\Api\Housekeeping\Incident;

use App\Helpers\FormRequestApi;
use Illuminate\Support\Facades\Auth;

class GetHSKIncidentReportRequest extends FormRequestApi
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
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $this->merge([
            'site_id_in' => $user->arrayOfSiteAccess(),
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