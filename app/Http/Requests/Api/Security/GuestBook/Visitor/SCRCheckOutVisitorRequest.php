<?php

namespace App\Http\Requests\Api\Security\GuestBook\Visitor;;

use App\Helpers\FormRequestApi;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Rules\ExistsUuid;

class SCRCheckOutVisitorRequest extends FormRequestApi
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
        $visitor = SCRVisitor::where('uuid', $this->visitor_uuid)->first();

        if (!$visitor) {
            throw new \Exception("Visitor not found.");
        }

        $visitor_card_uuid = SCRVisitorCard::where('uuid', $this->visitor_card_uuid)->first();

        if (!$visitor_card_uuid) {
            throw new \Exception("Visitor card not found.");
        }

        if ($visitor->status == 'check_out') {
            throw new \Exception("Visitor already checked out.");
        }

        $status = 'check_out';

        $check_out_by = auth()->user()->id;

        $this->merge([           
            'check_out_at' => now()->timestamp,
            'check_out_by' => $check_out_by,
            'status' => $status,
            'visitor_uuid' => $visitor->uuid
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
            'visitor_card_uuid' => ['nullable', 'string', new ExistsUuid(new SCRVisitorCard)],
            'notes' => ['required_without:visitor_card_uuid', 'nullable', 'string', 'max:500'],
        ];
    }
}