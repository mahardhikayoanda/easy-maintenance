<?php

namespace App\Http\Requests\Web\Housekeeping\MasterData\CheckUpItem;

use Illuminate\Foundation\Http\FormRequest;

class DeleteCheckUpItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('housekeeping_check_up_item_delete');
    }

    public function prepareForValidation()
    {
        $this->merge([
            'check_up_item_uuid' => $this->check_up_item_uuid,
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
