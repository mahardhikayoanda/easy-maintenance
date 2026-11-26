<?php

namespace App\Http\Requests\Api\Security\GuestBook\VisitorCard;;

use App\Helpers\FormRequestApi;
use App\Models\Security\GuestBook\SCRVisitor;
use App\Models\Security\GuestBook\SCRVisitorCard;
use Carbon\Carbon;

class   SCRCheckQrVisitorCardRequest extends FormRequestApi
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
        $visitor_card = SCRVisitorCard::where('qr_string', $this->qr_string)->first();

        if (!$visitor_card) {
            throw new \Exception('The card is not valid.');
        }

        if (!in_array($visitor_card->site->id, auth()->user()->arrayOfSiteAccess())) {
            throw new \Exception('You don’t have access.');
        }

        if ($this->visitor_status == 'check_in') {
            //Cek data 
            $check_visitor = SCRVisitor::where('visitor_card_id', $visitor_card->id)
                ->whereDate('visit_date', Carbon::createFromTimestamp(now()->timestamp)->format('Y-m-d'))
                ->first();

            if ($check_visitor) {
                throw new \Exception('This card has already been used today.');
            }            
        } else if ($this->visitor_status == 'check_out') {
            //Cek data
            $check_visitor = SCRVisitor::where('visitor_card_id', $visitor_card->id)
                ->whereDate('visit_date', Carbon::createFromTimestamp(now()->timestamp)->format('Y-m-d'))
                ->where('status', 'check_in')
                ->first();
                
            if (!$check_visitor) {
                throw new \Exception('This card has already checked out.');
            }
        }

        $this->merge([
            'visitor_card_uuid' => $visitor_card->uuid,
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
            //
        ];
    }
}