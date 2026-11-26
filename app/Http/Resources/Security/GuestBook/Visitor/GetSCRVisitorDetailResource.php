<?php

namespace App\Http\Resources\Security\GuestBook\Visitor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRVisitorDetailResource extends JsonResource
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
        $check_out = $this->check_out_at + $epoch_timezone;

        //photo in
        $photo_in = null;
        if (isset($this->photoIn)) {
            $photo_in = [
                "uuid" => $this->photoIn->uuid,
                "url" => $this->photoIn->url
            ];
        }

        $photo_out = null;
        if (isset($this->photoOut)) {
            $photo_out = [
                "uuid" => $this->photoOut->uuid,
                "url" => $this->photoOut->url,
            ];
        }

        return [
            'uuid' => $this->uuid,
            'guest_name' => $this->guest_name,
            'guest_phone_number' => $this->phone_number,
            'company' => $this->company,
            'meeting_with' => $this->meeting_with,
            'division' => $this->division,
            'appointment' => $this->appointment,
            'purpose' => $this->purpose,
            'version' => $this->version,
            'visitor_card_number' => $this->visitor_card_number,
            'security' => [
                'uuid' => $this->checkInBy->uuid,
                'name' => $this->checkInBy->name,
            ],
            'check_in' => [
                "photo" => $photo_in,
                "datetime" => $check_in
            ],
            'check_out' => [
                "photo" => $photo_out,
                "datetime" => $check_out
            ],
            'status' => [
                "value" => $this->status, 
                "label" => ucwords(str_replace("_", " ", $this->status))
            ],
            'visitor_card' => [
                'uuid' => $this->visitorCard->uuid,
                'card_number' => $this->visitorCard->card_number,
                "type" => ucwords(str_replace("_", " ", $this->visitorCard->card_type)),
            ],
            'site' => [
                'uuid' => $this->visitorCard->site->uuid,
                'site_name' => $this->visitorCard->site->name,
            ],
            'notes' => $this->notes
        ];
    }
}