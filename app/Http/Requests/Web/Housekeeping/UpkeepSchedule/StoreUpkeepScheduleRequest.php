<?php

namespace App\Http\Requests\Web\Housekeeping\UpkeepSchedule;

use Illuminate\Foundation\Http\FormRequest;

class StoreUpkeepScheduleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('upkeep_schedule_create');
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

