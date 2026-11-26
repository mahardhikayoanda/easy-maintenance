<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleArea;

use App\Exceptions\CustomException;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CreateUpkeepScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = app('StoreUpkeepScheduleAreaService')->execute([
            'upkeep_schedule_uuid' => $dto['upkeep_schedule_uuid'],
            'area_uuid' => $dto['area_uuid'],
            'area_location_uuid' => $dto['area_location_uuid'],
            'check_up_template_uuid' => $dto['check_up_template']->uuid,
            'status' => 1
        ], true);

        foreach ($dto['housekeeping_uuids'] as $uuid) {
            app('AddHousekeepingOnAreaUpkeepService')->execute([
                'housekeeping_uuid' => $uuid,
                'upkeep_schedule_area_uuid' => $model['data']->uuid
            ], true);
        }

        // check up items
        foreach ($dto['check_up_template']->checkUpTemplateItems as $item){
            $report = app('StoreUpkeepScheduleAreaReportService')->execute([
                'upkeep_schedule_area_uuid' => $model['data']->uuid,
                'check_up_item_id' => $item->check_up_item_id,
                'title' => $item->checkUpItem->title,
                'code' => $item->checkUpItem->code,
                'description' => $item->checkUpItem->description ?? null
            ], true);

            foreach ($item->checkUpItem->checkUpItemConditions as $condition) {
                $test = app('AddUpkeepReportConditionService')->execute([
                    'upkeep_schedule_area_report_uuid' => $report['data']->uuid,
                    'condition' => $condition->condition,
                    'index' => $condition->index,
                ], true);
            }
        }

        // send notif

        $this->results['message'] = "Upkeep Schedule Area successfully created";
        $this->results['data'] = $model['data'];
    }

    public function prepare ($dto) {
        $dto['housekeeping_uuids'] = explode(',' ,$dto['housekeepings']);

        $dto['check_up_template'] = CheckUpTemplate::where('deleted_at',null)
            ->where('area_id', $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']))
            ->where('area_location_id', $area_location_id = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']))
            ->first();

        if (!isset($dto['check_up_template']))
        throw new CustomException('no check up template found for area_location_id='.$area_location_id.' and area_id = '.$area_id.'', 400);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new UpkeepSchedule())],
            'area_uuid' => ['required', 'uuid', new ExistsUuid(new Area())],
            'area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation())],
            'housekeepings' => ['required', 'string'],
        ];
    }

}
