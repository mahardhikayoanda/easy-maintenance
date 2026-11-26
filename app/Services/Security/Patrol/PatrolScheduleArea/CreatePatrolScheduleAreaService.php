<?php
namespace App\Services\Security\Patrol\PatrolScheduleArea;

use App\Exceptions\CustomException;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Security\MasterData\CheckUpTemplate;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CreatePatrolScheduleAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = app('StorePatrolScheduleAreaService')->execute([
            'patrol_schedule_uuid' => $dto['patrol_schedule_uuid'],
            'area_uuid' => $dto['area_uuid'],
            'area_location_uuid' => $dto['area_location_uuid'],
            'check_up_template_uuid' => $dto['check_up_template']->uuid,
            'status' => 1
        ], true);

        foreach ($dto['security_uuids'] as $uuid) {
            app('AddSecurityOnAreaPatrolService')->execute([
                'security_uuid' => $uuid,
                'patrol_schedule_area_uuid' => $model['data']->uuid
            ], true);
        }

        // check up items
        foreach ($dto['check_up_template']->checkUpTemplateItems as $item){
            $report = app('StorePatrolScheduleAreaReportService')->execute([
                'patrol_schedule_area_uuid' => $model['data']->uuid,
                'check_up_item_id' => $item->check_up_item_id,
                'title' => $item->checkUpItem->title,
                'code' => $item->checkUpItem->code,
                'description' => $item->checkUpItem->description ?? null
            ], true);

            foreach ($item->checkUpItem->checkUpItemConditions as $condition) {
                $test = app('AddPatrolReportConditionService')->execute([
                    'patrol_schedule_area_report_uuid' => $report['data']->uuid,
                    'condition' => $condition->condition,
                    'index' => $condition->index,
                ], true);
            }
        }

        // send notif

        $this->results['message'] = "Patrol Schedule Area successfully created";
        $this->results['data'] = $model['data'];
    }

    public function prepare ($dto) {
        $dto['security_uuids'] = explode(',' ,$dto['securities']);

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
            'patrol_schedule_uuid' => ['required', 'uuid', new ExistsUuid(new PatrolSchedule())],
            'area_uuid' => ['required', 'uuid', new ExistsUuid(new Area())],
            'area_location_uuid' => ['required', 'uuid', new ExistsUuid(new AreaLocation())],
            'securities' => ['required', 'string'],
        ];
    }

}
