<?php

namespace App\Http\Requests\Web\Security\MasterData\CheckUpItem;

use Illuminate\Foundation\Http\FormRequest;

class StoreCheckUpItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_check_up_item_create');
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
