<?php

namespace App\Http\Resources\Security\GuestBook\Visitor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRVisitorReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $epoch_timezone = $this->timezone * 3600;

        $check_in = $this->check_in_at + $epoch_timezone;
        $check_out = isset($this->check_out_at) && isset($this->check_out_by) ? $this->check_out_at + $epoch_timezone : null;

        $identity_link = null;
        if ($this->guestIdentityCard && $this->guestIdentityCard->url) {
            $identity_link = asset($this->guestIdentityCard->url);
        }

        $photo_in_link = null;
        if ($this->photoIn && $this->photoIn->url) {
            $photo_in_link = asset($this->photoIn->url);
        }

        $photo_out_link = null;
        if ($this->photoOut && $this->photoOut->url) {
            $photo_out_link = asset($this->photoOut->url);
        }

        return [
            'site' => $this->visitorCard->site->name,
            'visit_date' => $this->visit_date,
            'site_name' => $this->visitorCard->site->name,
            'identity_link' => $identity_link,
            'photo_in_link' => $photo_in_link,
            'photo_out_link' => $photo_out_link,
            'guest_information' => $this->guest_name . " (" . $this->visitorCard->card_number . ")" . "\n" .
                                   $this->phone_number . "\n" . 
                                   $this->company,
            'meeting_detail' => "Meeting With : " . $this->meeting_with . "\n" .
                                "Purpose : " . $this->purpose . 
                                "\nScheduled : " . ($this->appointment == 't' ? 'Yes' : 'No'),
            'check_in_details' => "Time: " . ($this->check_in_at ? \Carbon\Carbon::createFromTimestamp($check_in)->format('d M Y, H:i') : '-') .
                                  "\nBy : " . ($this->checkInBy->name ?? '-'),
            'check_out_details' => "Time: " . ($this->check_out_at ? \Carbon\Carbon::createFromTimestamp($check_out)->format('d M Y, H:i') : '-') . 
                                   "\nBy : " . ($this->checkOutBy->name ?? '-'),
            'status' => ucwords(str_replace("_", " ", $this->status)),
        ];
    }
}