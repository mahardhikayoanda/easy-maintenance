<?php
namespace App\Services\Security\Report;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Carbon\Carbon;

class GetSecurityPerformanceService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        // Calculate schedule metrics
        $schedule_total = $this->countSchedule($dto, 1, null);
        $schedule_finished = $this->countSchedule($dto, 1, 5);
        $schedule_ontime_rate = $schedule_total > 0 ? round(($schedule_finished / $schedule_total) * 100, 2) : 0;
        $schedule_avg_duration = $this->averageLamaPengerjaan($dto, 1);

        // Calculate complaint metrics
        $complaint_total = $this->countSchedule($dto, 2, null);
        $complaint_finished = $this->countSchedule($dto, 2, 5);

        $this->results['data'] = [
            'schedule' => [
                'total_task' => $schedule_total,
                'finished_task' => $schedule_finished,
                'ontime_schedule_rate' => $schedule_ontime_rate,
                'average_schedule_duration' => $schedule_avg_duration
            ],
            'complaint' => [
                'total_task' => $complaint_total,
                'finished_task' => $complaint_finished
            ]
        ];
    }

    private function totalLamaPengerjaan ($dto,$patrol_type_id) {
        $schedules = $this->getSchedule($dto,$patrol_type_id,5)->get();

        $total_lama_pengerjaan = $schedules->map(function ($item) {
            return floor(Carbon::parse($item->start_at)->diffInMinutes(Carbon::parse($item->finish_at)));
        });

        return $total_lama_pengerjaan->sum();
    }

    private function averageLamaPengerjaan ($dto,$patrol_type_id) {
        $schedules = $this->getSchedule($dto,$patrol_type_id,5)->get();

        if ($schedules->count() == 0) {
            return 0;
        }

        $total_lama_pengerjaan = $schedules->map(function ($item) {
            return floor(Carbon::parse($item->start_at)->diffInMinutes(Carbon::parse($item->finish_at)));
        });

        return round($total_lama_pengerjaan->avg(), 2);
    }

    private function getSchedule ($dto,$patrol_type_id,$status) {
        if ($status !== null && in_array($status, [3,4,5])){
            $areas = PatrolScheduleArea::whereHas('securityOnAreaPatrol', function ($q) use ($dto){
                $q->where('security_id', $dto['security_id']);
            });
        } else {
            $areas = PatrolScheduleArea::where('deleted_at',null);
        }
        
        return $areas
        // ->where('security_id',  $dto['security_id'])
        ->whereHas('patrolSchedule', function ($q) use ($patrol_type_id,$status, $dto) {
            $q->where('patrol_type_id', $patrol_type_id)
            ->where('deleted_at',null);

            // Only filter by status if status is not null
            if ($status !== null) {
                $q->where('status',$status);
            }

            if ($status !== null && in_array($status, [1,2])){
                $q->whereHas('securityPatrolSchedules', function ($i) use ($dto) {
                    $i->where('security_id', $dto['security_id']);
                });
            }

            if (isset($dto['patrol_date_range'])) {
                $date = explode(' to ', $dto['patrol_date_range']);

                if (!isset($date[1])) {
                        $q->where(function ($q) use ($dto,$date) {
                            $date1 = $date[0];
                            $q->where(function($q) use ($date1) {
                                $q->where('datetime',">=",  $date1)->where('datetime','<', $date1+86400);
                            });
                            if (isset($dto['null_datetime'])) {
                                $q->orWhere('datetime', null);
                            }
                        });


                }else  {
                    $q->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where('datetime','>=',  $date1);
                        if (isset($dto['null_datetime'])) {
                            $q->orWhere('datetime', null);
                        }
                    });
                    $q->where(function ($q) use ($dto,$date) {
                        $date2 = $date[1];
                        $q->where('datetime','<',  $date2+86400);
                        if (isset($dto['null_datetime'])) {
                            $q->orWhere('datetime', null);
                        }
                    });
                }
            }

        });
    }

    private function countSchedule ($dto,$patrol_type_id,$status) {
        $result =  $this->getSchedule($dto,$patrol_type_id,$status);
        return $result->count();
    }

    public function prepare ($dto) {
        $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'security_uuid' => ['required','uuid', new ExistsUuid('users')],
        ];
    }

}
