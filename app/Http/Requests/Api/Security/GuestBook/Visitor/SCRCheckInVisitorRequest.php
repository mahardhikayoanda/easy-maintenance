<?php

namespace App\Http\Requests\Api\Security\GuestBook\Visitor;;

use App\Helpers\FormRequestApi;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Security\GuestBook\SCRVisitorCard;
use Carbon\Carbon;

class SCRCheckInVisitorRequest extends FormRequestApi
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
        //Visitor Card Check
        $visitor_card = SCRVisitorCard::where('uuid', $this->visitor_card_uuid)->first();
        if (!$visitor_card) {
            throw new \Exception('The card is not valid.');
        }

        if (!in_array($visitor_card->site->id, auth()->user()->arrayOfSiteAccess())) {
            throw new \Exception('You don’t have access.');
        }

        $visitor_card_number = $visitor_card->site->id . '-' . $visitor_card->card_number . '-' . str_replace("-", "", now()->timestamp);

        $check_in_by = auth()->user()->id;

        $status = 'check_in';

        //Cek data 
        $check_visitor = SCRVisitor::where('visitor_card_id', $visitor_card->id)
            ->whereDate('visit_date', Carbon::createFromTimestamp(now()->timestamp)->format('Y-m-d'))
            ->first();

        if ($check_visitor) {
            throw new \Exception('This card has already been used today.');
        }

        $this->merge([
            'visitor_card' => $visitor_card,
            'visitor_card_number' => $visitor_card_number,
            'visit_date' => Carbon::createFromTimestamp(now()->timestamp)->format('Y-m-d'),
            'check_in_at' => now()->timestamp,
            'check_in_by' => $check_in_by,
            'status' => $status,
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