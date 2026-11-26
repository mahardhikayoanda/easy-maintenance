<?php

namespace App\Services\Housekeeping\Attendance\Attendance;

use App\Models\Housekeeping\Attendance\Attendance;
use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GetHSKAttendanceReportService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        // Build query for attendance records
        $model = Attendance::with('housekeeping')->where('deleted_at',null)->orderBy('created_at', 'desc');

        // Filter by site
        if (isset($dto['site_id_in']) && is_array($dto['site_id_in']) && !empty($dto['site_id_in'])) {
            $housekeeping_ids = SiteHousekeeping::whereIn('site_id', $dto['site_id_in'])->pluck('housekeeping_id');
            $model->whereIn('housekeeping_id', $housekeeping_ids);
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $housekeeping_ids = SiteHousekeeping::where('site_id', $site_id)->pluck('housekeeping_id');
            $model->whereIn('housekeeping_id', $housekeeping_ids);
        }

        // Filter by specific housekeeping
        if (isset($dto['housekeeping_uuid'])) {
            $housekeeping_id = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);
            $model->where('housekeeping_id', $housekeeping_id);
        }

        // Filter by search param (housekeeping name)
        if (isset($dto['search_param']) && $dto['search_param'] != null) {
            $model->whereHas('housekeeping', function ($q) use ($dto) {
                $q->where('name', 'ILIKE', '%' . $dto['search_param'] . '%');
            });
        }

        // Filter by date range
        if (isset($dto['attendance_date_range'])) {
            $date = explode(' to ', $dto['attendance_date_range']);
            if (!isset($date[1])) {
                $model->where(function ($q) use ($date) {
                    $date1 = $date[0];
                    $q->where('created_at', ">=", $date1)->where('created_at', '<', $date1 + 86400);
                });
            } else {
                $model->where(function ($q) use ($date) {
                    $date1 = $date[0];
                    $q->where('created_at', '>=', $date1);
                });
                $model->where(function ($q) use ($date) {
                    $date2 = $date[1];
                    $q->where('created_at', '<', $date2 + 86400);
                });
            }
        }

        // Load housekeeping relationship if needed
        if (isset($dto['with']) && is_array($dto['with'])) {
            $model->with($dto['with']);
        }

        // Get all attendance records
        $allAttendances = $model->get();

        // Group by housekeeping_id and date
        $groupedData = $allAttendances->groupBy(function ($item) {
            return $item->housekeeping_id . '_' . Carbon::parse($item->created_at)->format('Y-m-d');
        })->map(function ($dayAttendances) {
            $firstRecord = $dayAttendances->first();
            
            // Get check-in and check-out records
            $checkIns = $dayAttendances->filter(function ($item) {
                return $item->type->value === 'check_in';
            })->sortBy('created_at');
            
            $checkOuts = $dayAttendances->filter(function ($item) {
                return $item->type->value === 'check_out';
            })->sortBy('created_at');
            
            $absent_in = $checkIns->first()?->created_at;
            $absent_out = $checkOuts->last()?->created_at;
            
            // Calculate working hours
            $work_hour = '-';
            if ($absent_in && $absent_out) {
                $total_seconds = Carbon::parse($absent_in)->diffInSeconds(Carbon::parse($absent_out));
                $hours = floor($total_seconds / 3600);
                $minutes = floor(($total_seconds % 3600) / 60);
                $work_hour = sprintf('%02d:%02d', $hours, $minutes);
            }
            
            // Create aggregated record
            return (object)[
                'uuid' => $firstRecord->uuid,
                'housekeeping_id' => $firstRecord->housekeeping_id,
                'housekeeping' => $firstRecord->housekeeping,
                'created_at' => $absent_in ?? $firstRecord->created_at,
                'absent_in' => $absent_in,
                'absent_out' => $absent_out,
                'work_hour' => $work_hour,
                'site_name' => null,
            ];
        })->values();

        // Add site names if requested
        if (isset($dto['with_site']) && $dto['with_site']) {
            $groupedData = $groupedData->map(function ($item) {
                if ($item->housekeeping) {
                    $item->site_name = Site::whereIn('id', $item->housekeeping->arrayOfSiteAccess())->pluck('name');
                }
                return $item;
            });
        }

        // Apply pagination
        $total = $groupedData->count();
        if (isset($dto['with_pagination']) && $dto['with_pagination']) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $total);
            
            $offset = ($dto['page'] - 1) * $dto['per_page'];
            $groupedData = $groupedData->slice($offset, $dto['per_page'])->values();
        }

        $this->results['message'] = 'Attendance report successfully fetched.';
        $this->results['data'] = $groupedData;
    }

    public function prepare($dto)
    {
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'attendance_date_range' => ['nullable', 'string'],
            'housekeeping_uuid' => ['nullable', 'uuid'],
            'housekeeping_id' => ['nullable', 'integer'],
            'site_id_in' => ['nullable', 'array'],
        ];
    }
}

