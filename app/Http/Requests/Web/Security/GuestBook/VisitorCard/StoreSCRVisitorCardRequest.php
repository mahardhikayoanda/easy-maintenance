<?php

namespace App\Http\Requests\Web\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Models\Site;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class StoreSCRVisitorCardRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return have_permission('security_visitor_card_create');
    }

    public function prepareForValidation(): void
    {
        $site = Site::where('uuid', $this->visitor_card_site_uuid)->first();

        if (!$site) {
            return;
        }

        $existingCards = SCRVisitorCard::where('site_id', $site->id)
            ->where('card_type', $this->visitor_card_type)
            ->whereRaw('CAST(card_number AS INTEGER) BETWEEN ? AND ?', [
                $this->visitor_card_card_number_start,
                $this->visitor_card_card_number_end
            ])
            ->get();

        if ($existingCards->isNotEmpty()) {
            $failedNumbers = $existingCards->pluck('card_number')->toArray();
            
            throw ValidationException::withMessages([
                'visitor_card_card_number_start' => "Card numbers " . implode(', ', $failedNumbers) . " already exist for this site.",
            ]);
        }

        $this->merge([
            'site_uuid' => $this->visitor_card_site_uuid,
            'card_type' => $this->visitor_card_type,
            'card_number_start' => $this->visitor_card_card_number_start,
            'card_number_end' => $this->visitor_card_card_number_end,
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
            'visitor_card_site_uuid' => ['required', 'uuid', 'exists:sites,uuid'],
            'visitor_card_type' => ['required', 'string'],
            'visitor_card_card_number_start' => ['required', 'integer', 'min:1'],
            'visitor_card_card_number_end' => ['required', 'integer', 'min:1', 'gte:visitor_card_card_number_start'],
        ];
    }

    public function messages(): array
    {
        return [
            'visitor_card_site_uuid.required' => 'The site field is required.',
            'visitor_card_site_uuid.exists' => 'The selected site is not valid.',
            'visitor_card_type.required' => 'The card type field is required.',
            'visitor_card_card_number_start.required' => 'The card number start field is required.',
            'visitor_card_card_number_end.required' => 'The card number end field is required.',
            'visitor_card_card_number_end.gte' => 'The card number end must be greater than or equal to the start number.',
        ];
    }
}
