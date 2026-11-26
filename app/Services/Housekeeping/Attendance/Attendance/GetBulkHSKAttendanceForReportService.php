<?php

namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetBulkHSKAttendanceForReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $start = $dto['start'];
        $end = $dto['end'] ?? $start;
        $housekeeping_ids = $dto['housekeeping_ids']; // Array of housekeeping IDs

        // Single query to get all attendance data for all housekeeping
        $attendances = DB::select("
            SELECT 
                housekeeping_id,
                DATE(to_timestamp(created_at)) as date,
                created_at,
                latitude,
                longitude,
                type,
                timezone
            FROM hsk_atd_attendances 
            WHERE deleted_at IS NULL 
            AND created_at BETWEEN ? AND (? + 86400) 
            AND housekeeping_id = ANY(?)
            ORDER BY housekeeping_id, date, created_at
        ", [$start, $end, '{' . implode(',', $housekeeping_ids) . '}']);

        // Group by housekeeping_id and date
        $grouped = collect($attendances)->groupBy(function ($item) {
            return $item->housekeeping_id . '_' . $item->date;
        });

        // Transform data
        $result = [];
        foreach ($housekeeping_ids as $housekeeping_id) {
            $user_data = [];
            
            $dates = collect($attendances)
                ->where('housekeeping_id', $housekeeping_id)
                ->pluck('date')
                ->unique()
                ->sort()
                ->values();

            foreach ($dates as $date) {
                $key = $housekeeping_id . '_' . $date;
                $dayAttendances = $grouped->get($key, collect());
                
                $check_ins = $dayAttendances->filter(fn($item) => $item->type === 'check_in')
                    ->sortBy('created_at');
                
                $check_outs = $dayAttendances->filter(fn($item) => $item->type === 'check_out')
                    ->sortBy('created_at');
                
                $first_check_in = $check_ins->first();
                $last_check_out = $check_outs->last();
                
                $attendance_detail = [];
                if ($first_check_in) {
                    $detail = new \stdClass();
                    $detail->absent_in = $first_check_in->created_at;
                    $detail->current_location_in = ($first_check_in->latitude && $first_check_in->longitude) ? 
                        "latitude:{$first_check_in->latitude}, longitude:{$first_check_in->longitude}" : '-';
                    
                    if ($last_check_out) {
                        $detail->absent_out = $last_check_out->created_at;
                        $detail->current_location_out = ($last_check_out->latitude && $last_check_out->longitude) ? 
                            "latitude:{$last_check_out->latitude}, longitude:{$last_check_out->longitude}" : '-';
                    } else {
                        $detail->absent_out = null;
                        $detail->current_location_out = '-';
                    }
                    
                    $attendance_detail[] = $detail;
                }
                
                // Calculate total time
                $total_time = 0;
                foreach ($attendance_detail as $detail) {
                    if ($detail->absent_out != null) {
                        $total_time += ($detail->absent_out - $detail->absent_in);
                    }
                }
                
                $day_data = new \stdClass();
                $day_data->date = $date;
                $day_data->attendance_detail = $attendance_detail;
                $day_data->total_time = gmdate("H:i", $total_time);
                
                $user_data[] = $day_data;
            }
            
            $result[$housekeeping_id] = $user_data;
        }

        $this->results['message'] = "Bulk attendance successfully fetched";
        $this->results['data'] = $result;
    }

    public function rules($dto)
    {
        return [
            'housekeeping_ids' => ['required', 'array'],
            'housekeeping_ids.*' => ['required', 'integer'],
            'start' => ['required', 'numeric'],
            'end' => ['required', 'numeric']
        ];
    }
}

