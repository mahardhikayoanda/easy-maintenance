<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepScheduleByDateRange extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $upkeep_schedules = UpkeepSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->get();

        $deleted_schedules_count = 0;
        if (count($upkeep_schedules) > 0){
            foreach ($upkeep_schedules as $item) {
                app('DeleteUpkeepScheduleService')->execute([
                    'upkeep_schedule_uuid' => $item->uuid,
                    'version' => $item->version
                ], true);
                $deleted_schedules_count++;
            }
        }

        // check upkeep title
        $titles = UpkeepTitle::whereDoesntHave('upkeepScheduleExists')->where('deleted_at', null)->get();
        
        $deleted_titles_count = 0;
        if (count($titles) > 0){
            foreach ($titles as $item){
                app('DeleteUpkeepTitleService')->execute([
                    'upkeep_title_uuid' => $item->uuid,
                    'version' => $item->version
                ], true);
                $deleted_titles_count++;
            }
        }

        $total_deleted = $deleted_schedules_count + $deleted_titles_count;
        
        $this->results['message'] = "Successfully deleted {$deleted_schedules_count} upkeep schedules and {$deleted_titles_count} upkeep titles (Total: {$total_deleted} records)";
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

        $schedules_count = UpkeepSchedule::where('status', 1)
        ->where('datetime', '>=', $dto['start_datetime'])
        ->where('datetime', '<=', $dto['end_datetime'])
        ->whereIn('site_id', $dto['site_ids'])
        ->where('deleted_at', null)
        ->count();

        // check upkeep title count
        $titles_count = UpkeepTitle::whereHas('upkeepSchedules', function ($dt) use ($dto) {
            $dt->where('deleted_at', null)
            ->where('datetime', '>=', $dto['start_datetime'])
            ->where('datetime', '<=', $dto['end_datetime'])
            ->whereIn('site_id', $dto['site_ids']);
        })->where('deleted_at', null)->count();
        
        $total_count = $schedules_count + $titles_count;
        
        $this->results['message'] = "Found {$schedules_count} upkeep schedules and {$titles_count} upkeep titles to delete (Total: {$total_count} records)";
        $this->results['data'] = [
            'schedules_count' => $schedules_count,
            'titles_count' => $titles_count,
            'total_count' => $total_count
        ];

        return $this->results;
    }

}


