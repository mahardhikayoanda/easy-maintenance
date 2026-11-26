<?php
namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Helpers\DateTime;
use App\Models\Housekeeping\Attendance\Attendance;
use App\Models\FileStorage;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetAttendanceForHousekeepingService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        // Get distinct dates for the housekeeping user
        $data = DB::select("
            SELECT DISTINCT housekeeping_id, DATE(to_timestamp(created_at)) as date 
            FROM hsk_atd_attendances 
            WHERE deleted_at IS NULL 
            AND created_at BETWEEN ? AND (? + 86400) 
            AND housekeeping_id = ? 
            ORDER BY DATE(to_timestamp(created_at)) ASC
        ", [$dto['start'], $dto['end'], $dto['housekeeping_id']]);

        $data = collect($data)->transform(function ($dt) {
            // Get attendance details for each date
            $dt->attendance_detail = DB::select("
                SELECT created_at, latitude as lat, longitude as lng, location, type 
                FROM hsk_atd_attendances 
                WHERE deleted_at IS NULL 
                AND DATE(to_timestamp(created_at)) = ?::date 
                AND housekeeping_id = ? 
                ORDER BY created_at
            ", [$dt->date, $dt->housekeeping_id]);
            
            $dt->user = User::find($dt->housekeeping_id);
            
            // Calculate check-in and check-out times
            $check_ins = collect($dt->attendance_detail)->filter(function ($item) {
                return $item->type === 'check_in';
            })->sortBy('created_at');
            
            $check_outs = collect($dt->attendance_detail)->filter(function ($item) {
                return $item->type === 'check_out';
            })->sortBy('created_at');
            
            $first_check_in = $check_ins->first();
            $last_check_out = $check_outs->last();
            
            // Transform attendance detail to match expected format
            $attendance_detail = [];
            if ($first_check_in) {
                $detail = new \stdClass();
                $detail->absent_in = $first_check_in->created_at;
                $detail->current_location_in = $first_check_in->location ?? 
                    ($first_check_in->lat && $first_check_in->lng ? 
                    "lat:{$first_check_in->lat},lng:{$first_check_in->lng}" : '-');
                
                if ($last_check_out) {
                    $detail->absent_out = $last_check_out->created_at;
                    $detail->current_location_out = $last_check_out->location ?? 
                        ($last_check_out->lat && $last_check_out->lng ? 
                        "lat:{$last_check_out->lat},lng:{$last_check_out->lng}" : '-');
                } else {
                    $detail->absent_out = null;
                    $detail->current_location_out = '-';
                }
                
                $attendance_detail[] = $detail;
            }
            
            $dt->attendance_detail = $attendance_detail;
            
            unset($dt->housekeeping_id);
            
            // Calculate total time
            $total_time = 0;
            foreach ($dt->attendance_detail as $attendance_detail) {
                if ($attendance_detail->absent_out != null) {
                    $total_time += ($attendance_detail->absent_out - $attendance_detail->absent_in);
                }
            }
            $dt->total_time = gmdate("H:i", $total_time);
            
            return $dt;
        });

        $this->results['message'] = "Attendance successfully fetched";
        $this->results['data'] = $data;
    }


    public function prepare ($dto) {
        $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'housekeeping_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'start' => ['required', 'numeric'],
            'end' => ['required', 'numeric']
        ];
    }

}

