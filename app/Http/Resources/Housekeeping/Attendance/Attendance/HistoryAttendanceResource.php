<?php

namespace App\Http\Resources\Housekeeping\Attendance\Attendance;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoryAttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $epoch_timezone = $this->timezone * 3600;
        $created = $this->created_at->format('U') + $epoch_timezone;
        
        return [
            'uuid' => $this->uuid,
            'date' => Carbon::createFromTimestamp($created)->format('d F, Y'),
            'time' => Carbon::createFromTimestamp($created)->format('h:i A'),
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'type' => [
                'value' => $this->type,
                'label' => $this->type->label(),
            ],
        ];
    }
}
