<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\CheckUpTemplate;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCheckUpTemplateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_check_up_template_update');
    }

    public function prepareForValidation()
    {
        $this->merge([
            'check_up_template_uuid' => $this->check_up_template_uuid,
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
