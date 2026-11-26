<?php

namespace App\Services\Home\Housekeeping;

use App\Models\Housekeeping\Upkeep\UpkeepType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetHomeHousekeepingService extends DefaultService implements ServiceInterface
{
    private const STATUS_COMPLETED = 5;

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $today = Carbon::now();
        $epoch_date_range = $today->copy()->startOfDay()->timestamp . ' to ' . $today->copy()->endOfDay()->timestamp;
        $string_date_range = $today->copy()->startOfDay()->format('Y-m-d') . ' to ' . $today->copy()->endOfDay()->format('Y-m-d');

        $upkeep_type_uuids = UpkeepType::find([1, 2])->pluck('uuid', 'id');
        $schedule_type_uuid = $upkeep_type_uuids[1] ?? null;
        $complaint_type_uuid = $upkeep_type_uuids[2] ?? null;

        //Upkeep
        $count_upkeep_schedule_completed = $this->getUpkeepCount($schedule_type_uuid, $epoch_date_range, self::STATUS_COMPLETED, $dto['assigned_housekeeping_uuid'], $dto['site_id_in']);
        $count_upkeep_schedules = $this->getUpkeepCount($schedule_type_uuid, $epoch_date_range, null, $dto['assigned_housekeeping_uuid'], $dto['site_id_in']);

        $count_upkeep_complaint_completed = $this->getUpkeepCount($complaint_type_uuid, $epoch_date_range, self::STATUS_COMPLETED, $dto['assigned_housekeeping_uuid'], $dto['site_id_in']);
        $count_upkeep_complaints = $this->getUpkeepCount($complaint_type_uuid, $epoch_date_range, null, $dto['assigned_housekeeping_uuid'], $dto['site_id_in']);

        //Performance
        $performance_schedule = ($count_upkeep_schedules > 0)
            ? round($count_upkeep_schedule_completed / $count_upkeep_schedules, 2)
            : 0;
            
        $performance_complaint = ($count_upkeep_complaints > 0)
            ? round($count_upkeep_complaint_completed / $count_upkeep_complaints, 2)
            : 0;

        $this->results['data'] = [
            "progress_today" => [
                "upkeep" => [
                    "completed" => $count_upkeep_schedule_completed,
                    "total" => $count_upkeep_schedules,
                ],
                "complaint" => [
                    "completed" => $count_upkeep_complaint_completed,
                    "total" => $count_upkeep_complaints,
                ],
            ],
            "performance" => [
                "completed_schedule" => $performance_schedule ?? 0.85, //belum kehitung performance nya
                "completed_complaint" => $performance_complaint ?? 0.85, //belum kehitung performance nya
            ],
        ];      
    }

    private function getUpkeepCount(?string $type_uuid, string $date_range, ?int $status = null, ?string $assigned_housekeeping_uuid = null, array $site_id_in): int
    {
        if (!$type_uuid) {
            return 0;
        }

        $params = [
            'upkeep_type_uuid' => $type_uuid,
            'upkeep_date_range' => $date_range,
            'assigned_housekeeping_uuid' => $assigned_housekeeping_uuid,
            'site_id_in' => $site_id_in
        ];

        if ($status) {
            $params['status'] = $status;
        }

        $data = app('GetUpkeepScheduleService')->execute($params)['data'];
        return count($data);
    }

    public function prepare($dto)
    {
        $dto['site'] = app('GetSite')->execute([])['data'];
        return $dto;
    }
}