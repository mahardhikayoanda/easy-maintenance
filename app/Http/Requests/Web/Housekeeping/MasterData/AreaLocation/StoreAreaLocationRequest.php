<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\AreaLocation;

use Illuminate\Foundation\Http\FormRequest;

class StoreAreaLocationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_area_location_create');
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
