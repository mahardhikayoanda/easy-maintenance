<?php

namespace App\Http\Resources\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitor;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SCRCheckQrVisitorCardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $check_visitor = SCRVisitor::where('visitor_card_id', $this->id)
            ->whereDate('visit_date', Carbon::createFromTimestamp(now()->timestamp)->format('Y-m-d'))
            ->where('status', 'check_in')
            ->first();
        
        return [
            'uuid' => $this->uuid,
            'qr_string' => $this->qr_string,
            'card_number' => $this->card_number . "-" . $this->site->name,
            'visitor_uuid' => isset($check_visitor) ? $check_visitor->uuid : null
        ];
    }
}
