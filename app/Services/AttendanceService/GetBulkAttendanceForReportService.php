<?php

namespace App\Services\AttendanceService;

use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetBulkAttendanceForReportService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $start = $dto['start'];
        $end = $dto['end'] ?? $start;
        $user_ids = $dto['user_ids']; // Array of user IDs

        // Single query to get all attendance data for all users
        $attendances = DB::select("
            SELECT 
                user_id,
                to_timestamp(absent_schedule)::date as date,
                absent_in,
                current_location_in,
                absent_out,
                current_location_out
            FROM attendances 
            WHERE deleted_at IS NULL 
            AND absent_schedule BETWEEN ? AND (? + 86400) 
            AND user_id = ANY(?)
            ORDER BY user_id, date, absent_in
        ", [$start, $end, '{' . implode(',', $user_ids) . '}']);

        // Group by user_id and date
        $grouped = collect($attendances)->groupBy(function ($item) {
            return $item->user_id . '_' . $item->date;
        });

        // Transform data
        $result = [];
        foreach ($user_ids as $user_id) {
            $user_data = [];
            
            $dates = collect($attendances)
                ->where('user_id', $user_id)
                ->pluck('date')
                ->unique()
                ->sort()
                ->values();

            foreach ($dates as $date) {
                $key = $user_id . '_' . $date;
                $dayAttendances = $grouped->get($key, collect());
                
                $attendance_detail = $dayAttendances->map(function($item) {
                    $detail = new \stdClass();
                    $detail->absent_in = $item->absent_in;
                    $detail->current_location_in = $item->current_location_in ?? '-';
                    $detail->absent_out = $item->absent_out;
                    $detail->current_location_out = $item->current_location_out ?? '-';
                    return $detail;
                })->toArray();
                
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
            
            $result[$user_id] = $user_data;
        }

        $this->results['message'] = "Bulk attendance successfully fetched";
        $this->results['data'] = $result;
    }

    public function rules($dto)
    {
        return [
            'user_ids' => ['required', 'array'],
            'user_ids.*' => ['required', 'integer'],
            'start' => ['required', 'numeric'],
            'end' => ['required', 'numeric']
        ];
    }
}

