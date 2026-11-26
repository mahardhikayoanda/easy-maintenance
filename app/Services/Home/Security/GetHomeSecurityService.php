<?php

namespace App\Services\Home\Security;

use App\Models\Security\Patrol\PatrolType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetHomeSecurityService extends DefaultService implements ServiceInterface
{
    private const STATUS_COMPLETED = 5;

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $today = Carbon::now();
        $epoch_date_range = $today->copy()->startOfDay()->timestamp . ' to ' . $today->copy()->endOfDay()->timestamp;
        $string_date_range = $today->copy()->startOfDay()->format('Y-m-d') . ' to ' . $today->copy()->endOfDay()->format('Y-m-d');

        $patrol_type_uuids = PatrolType::find([1, 2])->pluck('uuid', 'id');
        $schedule_type_uuid = $patrol_type_uuids[1] ?? null;
        $complaint_type_uuid = $patrol_type_uuids[2] ?? null;

        //Patrol
        $count_patrol_schedule_completed = $this->getPatrolCount($schedule_type_uuid, $epoch_date_range, self::STATUS_COMPLETED, $dto['assigned_security_uuid'], $dto['site_id_in']);
        $count_patrol_schedules = $this->getPatrolCount($schedule_type_uuid, $epoch_date_range, null, $dto['assigned_security_uuid'], $dto['site_id_in']);

        $count_patrol_complaint_completed = $this->getPatrolCount($complaint_type_uuid, $epoch_date_range, self::STATUS_COMPLETED, $dto['assigned_security_uuid'], $dto['site_id_in']);
        $count_patrol_complaints = $this->getPatrolCount($complaint_type_uuid, $epoch_date_range, null, $dto['assigned_security_uuid'], $dto['site_id_in']);

        //Visitor
        $count_visitor_check_ins = $this->getVisitorCount($string_date_range, 'check_in', $dto['site_id_in']);
        $count_visitor_total = $this->getVisitorCount($string_date_range, null, $dto['site_id_in']);

        //Performance
        $performance_schedule = ($count_patrol_schedules > 0)
            ? round($count_patrol_schedule_completed / $count_patrol_schedules, 2)
            : 0;
            
        $performance_complaint = ($count_patrol_complaints > 0)
            ? round($count_patrol_complaint_completed / $count_patrol_complaints, 2)
            : 0;

        $this->results['data'] = [
            "progress_today" => [
                "patroli" => [
                    "completed" => $count_patrol_schedule_completed,
                    "total" => $count_patrol_schedules,
                ],
                "complaint" => [
                    "completed" => $count_patrol_complaint_completed,
                    "total" => $count_patrol_complaints,
                ],
            ],
            "visitor_today" => [
                "currently_visiting" => $count_visitor_check_ins,
                "total" => $count_visitor_total,
            ],
            "performance" => [
                "completed_schedule" => $performance_schedule ?? 0.85, //belum kehitung performance nya
                "completed_complaint" => $performance_complaint ?? 0.85, //belum kehitung performance nya
            ],
        ];      
    }

    private function getPatrolCount(?string $type_uuid, string $date_range, ?int $status = null, ?string $assigned_security_uuid = null, array $site_id_in): int
    {
        if (!$type_uuid) {
            return 0;
        }

        $params = [
            'patrol_type_uuid' => $type_uuid,
            'patrol_date_range' => $date_range,
            'assigned_security_uuid' => $assigned_security_uuid,
            'site_id_in' => $site_id_in
        ];

        if ($status) {
            $params['status'] = $status;
        }

        $data = app('GetPatrolScheduleService')->execute($params)['data'];
        return count($data);
    }

    /**
     * Helper method to get visitor data count.
     */
    private function getVisitorCount(string $date_range, ?string $status = null, array $site_id_in): int
    {
        $params = [
            'visitor_date_range' => $date_range,
            'site_id_in' => $site_id_in
            //belum ada param auth()->user()->uuid
        ];

        if ($status) {
            $params['visitor_status'] = $status;
        }
        
        $data = app('GetSCRVisitorService')->execute($params)['data'];
        return count($data);
    }

    public function prepare($dto)
    {
        $dto['site'] = app('GetSite')->execute([])['data'];
        return $dto;
    }
}