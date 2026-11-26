<?php

namespace App\Services\Security\Patrol;

use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetPatrolAreaActivitiesService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = PatrolScheduleAreaReport::orderBy($dto['sort_by'], $dto['sort_type']);

        // Filter by patrol schedule area UUID
        if (isset($dto['patrol_schedule_area_uuid']) && $dto['patrol_schedule_area_uuid'] != '') {
            // First get the patrol schedule area ID from UUID
            $patrol_schedule_area = \App\Models\Security\Patrol\PatrolScheduleArea::where('uuid', $dto['patrol_schedule_area_uuid'])->first();
            if ($patrol_schedule_area) {
                $model->where('patrol_schedule_area_id', $patrol_schedule_area->id);
            } else {
                // If patrol schedule area not found, return empty result
                $this->results['message'] = 'Patrol schedule area not found.';
                $this->results['data'] = [];
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], 0);
                return;
            }
        }

        // Filter by site access
        if (isset($dto['site_id_in']) && !empty($dto['site_id_in'])) {
            $model->whereHas('patrolScheduleArea.patrolSchedule', function ($query) use ($dto) {
                $query->whereIn('site_id', $dto['site_id_in']);
            });
        }

        // Search functionality
        if (isset($dto['search_param']) && $dto['search_param'] != null) {
            $model->where(function ($query) use ($dto) {
                $query->where('title', 'ILIKE', '%' . $dto['search_param'] . '%')
                    ->orWhere('description', 'ILIKE', '%' . $dto['search_param'] . '%')
                    ->orWhere('remark', 'ILIKE', '%' . $dto['search_param'] . '%');
            });
        }

        // Include relationships
        $model->with([
            'checkUpItem',
            'patrolScheduleArea.area',
            'patrolScheduleArea.patrolSchedule',
            'createdBy'
        ]);

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        // Transform data to match expected format
        $transformedData = $data->map(function ($report) {
            return [
                'activity_name' => $report->title ?? $report->checkUpItem->name ?? 'Unknown Activity',
                'activity_time' => $report->created_at,
                'status' => $this->getActivityStatus($report),
                'notes' => $report->remark ?? $report->description ?? null,
                'description' => $report->description ?? null,
                'code' => $report->code ?? null,
                'created_by' => $report->createdBy->name ?? null,
                'area_name' => $report->patrolScheduleArea->area->name ?? null,
                'patrol_schedule_no' => $report->patrolScheduleArea->patrolSchedule->patrol_no ?? null,
            ];
        });

        $this->results['message'] = 'Patrol area activities successfully fetched.';
        $this->results['data'] = $transformedData;
    }

    private function getActivityStatus($report)
    {
        // Determine status based on report data
        if ($report->remark) {
            return 'Completed';
        }
        
        if ($report->description) {
            return 'In Progress';
        }
        
        return 'Pending';
    }
}
