<?php
namespace App\Services\MaintenanceScheduleService;

use App\Models\MaintenanceSchedule;
use App\Models\MaintenanceTitle;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteMaintenanceScheduleByDateRange extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedules = MaintenanceSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->get();

        $deleted_schedules_count = 0;
        if (count($maintenance_schedules) > 0){
            foreach ($maintenance_schedules as $item) {
                app('DeleteMaintenanceSchedule')->execute([
                    'maintenance_schedule_uuid' => $item->uuid
                ], true);
                $deleted_schedules_count++;
            }
        }

        // check maintenance title
        $titles = MaintenanceTitle::whereDoesntHave('maintenanceScheduleExists')->where('deleted_at', null)->get();
        
        $deleted_titles_count = 0;
        if (count($titles) > 0){
            foreach ($titles as $item){
                app('DeleteMaintenanceTitle')->execute([
                    'maintenance_title_uuid' => $item->uuid
                ], true);
                $deleted_titles_count++;
            }
        }

        $total_deleted = $deleted_schedules_count + $deleted_titles_count;
        
        $this->results['message'] = "Successfully deleted {$deleted_schedules_count} maintenance schedules and {$deleted_titles_count} maintenance titles (Total: {$total_deleted} records)";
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

        $maintenance_schedules_count = MaintenanceSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->count();

        // check maintenance title count
        $titles_count = MaintenanceTitle::whereHas('maintenanceSchedules', function ($dt) use ($dto) {
            $dt->where('deleted_at', null)
            ->where('datetime', '>=', $dto['start_datetime'])
            ->where('datetime', '<=', $dto['end_datetime'])
            ->whereIn('site_id', $dto['site_ids']);
        })->where('deleted_at', null)->count();
        
        $total_count = $maintenance_schedules_count + $titles_count;
        
        $this->results['message'] = "Found {$maintenance_schedules_count} maintenance schedules and {$titles_count} maintenance titles to delete (Total: {$total_count} records)";
        $this->results['data'] = [
            'schedules_count' => $maintenance_schedules_count,
            'titles_count' => $titles_count,
            'total_count' => $total_count
        ];

        return $this->results;
    }

}
