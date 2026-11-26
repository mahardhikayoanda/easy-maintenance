<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolTitle;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolScheduleByDateRange extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $patrol_schedules = PatrolSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->get();

        // return $this->results['data'] = $patrol_schedules;

        $deleted_schedules_count = 0;
        if (count($patrol_schedules) > 0){
            foreach ($patrol_schedules as $item) {
                app('DeletePatrolScheduleService')->execute([
                    'patrol_schedule_uuid' => $item->uuid,
                    'version' => $item->version
                ], true);
                $deleted_schedules_count++;
            }
        }

        // check patrol title
        $titles = PatrolTitle::whereDoesntHave('patrolScheduleExists')->where('deleted_at', null)->get();
        
        $deleted_titles_count = 0;
        if (count($titles) > 0){
            foreach ($titles as $item){
                app('DeletePatrolTitleService')->execute([
                    'patrol_title_uuid' => $item->uuid,
                    'version' => $item->version
                ], true);
                $deleted_titles_count++;
            }
        }
        $total_deleted = $deleted_schedules_count + $deleted_titles_count;
        
        $this->results['message'] = "Successfully deleted {$deleted_schedules_count} patrol schedules and {$deleted_titles_count} patrol titles (Total: {$total_deleted} records)";
        $this->results['data'] = [
            'deleted_schedules_count' => $deleted_schedules_count,
            'deleted_titles_count' => $deleted_titles_count,
            'total_deleted' => $total_deleted
        ];
    }

    public function prepare ($dto) {
        if (isset($dto['sites']) && is_array($dto['sites'])) {
            $dto['site_ids'] = [];
            foreach ($dto['sites'] as $site_uuid) {
                $site_id = $this->findIdByUuid(Site::query(), $site_uuid);
                array_push($dto['site_ids'], $site_id);
            }
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            'sites' => ['required', 'array', 'min:1'],
            'sites.*' => ['nullable', 'string', new ExistsUuid(new Site())],

            'start_datetime' => ['required', 'integer'],
            'end_datetime' => ['required', 'integer']
        ];
    }

    public function getDeleteCount($dto)
    {
        $dto = $this->prepare($dto);

        $patrol_schedules_count = PatrolSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->count();

        // check patrol title count
        $titles_count = PatrolTitle::whereHas('patrolSchedules', function ($dt) use ($dto) {
            $dt->where('deleted_at', null)
            ->where('datetime', '>=', $dto['start_datetime'])
            ->where('datetime', '<=', $dto['end_datetime'])
            ->whereIn('site_id', $dto['site_ids']);
        })->where('deleted_at', null)->count();
        
        $total_count = $patrol_schedules_count + $titles_count;
        
        $this->results['message'] = "Found {$patrol_schedules_count} patrol schedules and {$titles_count} patrol titles to delete (Total: {$total_count} records)";
        $this->results['data'] = [
            'schedules_count' => $patrol_schedules_count,
            'titles_count' => $titles_count,
            'total_count' => $total_count
        ];

        return $this->results;
    }

}
