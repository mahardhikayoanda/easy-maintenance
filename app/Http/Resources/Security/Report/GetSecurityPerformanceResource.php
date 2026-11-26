<?php

namespace App\Http\Resources\Security\Report;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetSecurityPerformanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // $epoch_timezone = $this->timezone * 3600;

        // $check_in = $this->check_in_at + $epoch_timezone;
        // $check_out = isset($this->check_out_at) && isset($this->check_out_by) ? $this->check_out_at + $epoch_timezone : null;

        return [
            // 'uuid' => $this->uuid,
            'uuid' => 1
            // 'visitor_card_number' => $this->visitor_card_number,
            // 'guest_name' => $this->guest_name,
            // 'company' => $this->company,
            // 'meeting_with' => $this->meeting_with,
            // 'check_in_at' => $check_in,
            // 'check_out_at' => $check_out,
            // 'status' => [
            //     "value" => $this->status, 
            //     "label" => ucwords(str_replace("_", " ", $this->status))
            // ]
        ];
    }
}