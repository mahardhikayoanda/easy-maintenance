<?php

namespace App\Http\Requests\Web\Security\GuestBook\VisitorCard;

use Illuminate\Foundation\Http\FormRequest;

class CreateSCRVisitorCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_visitor_card_create');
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
