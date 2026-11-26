<?php

namespace App\Http\Requests\Api\Housekeeping\Attendance\Attendance;

use App\Helpers\FormRequestApi;
use Illuminate\Support\Facades\Auth;

class CheckOutAttendanceRequest extends FormRequestApi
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
            'housekeeping_uuid' => $this->housekeeping_uuid ?? Auth::user()->uuid,
            'type' => 'check_out',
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
