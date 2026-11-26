<?php

namespace App\Http\Requests\Web\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitorCard;
use Illuminate\Foundation\Http\FormRequest;

class DownloadSCRVisitorCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_visitor_card_download');
    }

    public function prepareForValidation(): void
    {
        $visitor_card = SCRVisitorCard::where('deleted_at', null)->where('uuid', $this->visitor_card_uuid)->first();

        if (!$visitor_card) {
            throw new \Exception("Visitor Card not found");
        }

        $this->merge([
            'visitor_card' => $visitor_card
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

    public function messages(): array
    {
        return [
           
        ];
    }
}
