<?php

namespace App\Http\Resources;

use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAvailableTechnicianResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $first_attendance_today = Attendance::where('user_id', $this->id)
            ->whereBetween('absent_in', [Carbon::now()->startOfDay()->timestamp, Carbon::now()->endOf('day')->timestamp])
            ->orderBy('absent_in', 'asc')
            ->first();

        isset($first_attendance_today) 
        ? $data['absent_datetime'] = $first_attendance_today->absent_in
        : $data['absent_datetime'] = null;
        
        return $data;
    }
}
