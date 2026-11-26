<?php

namespace App\Http\Resources\Security\GuestBook\Visitor;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSCRVisitorResource extends JsonResource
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

        return [
            'uuid' => $this->uuid,
            'visitor_card_number' => $this->visitor_card_number,
            'guest_name' => $this->guest_name,
            'company' => $this->company,
            'meeting_with' => $this->meeting_with,
            'division' => $this->division,
            'check_in_at' => $check_in,
            'check_out_at' => $check_out,
            'version' => $this->version,
            'status' => [
                "value" => $this->status, 
                "label" => ucwords(str_replace("_", " ", $this->status))
            ],
            'site' => [
                'uuid' => $this->visitorCard->site->uuid,
                'site_name' => $this->visitorCard->site->name,
            ],
            'visitor_card' => [
                'uuid' => $this->visitorCard->uuid,
                'card_number' => $this->visitorCard->card_number,
                "type" => ucwords(str_replace("_", " ", $this->visitorCard->card_type)),
            ],
        ];
    }
}