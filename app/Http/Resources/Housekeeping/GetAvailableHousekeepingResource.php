<?php

namespace App\Http\Resources\Housekeeping;

use App\Models\Housekeeping\Attendance\Attendance as HousekeepingAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GetAvailableHousekeepingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = parent::toArray($request);

        $first_attendance_today = HousekeepingAttendance::where('housekeeping_id', $this->id)
            ->whereBetween('created_at', [Carbon::now()->startOfDay()->timestamp, Carbon::now()->endOf('day')->timestamp])
            ->where('type', 'check_in')
            ->orderBy('created_at', 'asc')
            ->first();

        isset($first_attendance_today) 
        ? $data['absent_datetime'] = Carbon::parse($first_attendance_today->created_at)->timestamp
        : $data['absent_datetime'] = null;
        
        return $data;
    }
}
