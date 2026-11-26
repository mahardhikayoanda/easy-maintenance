<?php
namespace App\Services\Security\Patrol\PatrolScheduleAreaReportImage;

use App\Models\FileStorage;
use App\Models\MaintenanceAsset;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Models\Security\Patrol\PatrolScheduleAreaReportImage;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemovePatrolScheduleAreaReportImageService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        PatrolScheduleAreaReportImage::where('photo_id',$dto['photo_id'])->where('patrol_schedule_area_report_id', $dto['patrol_schedule_area_report_id'])->delete();
        FileStorage::find($dto['photo_id'])->update(['is_used' => false]);

        $this->results['data'] = [];
        $this->results['message'] = "Photo successfully removed from Patrol Schedule Area Report";
    }


    private function prepare ($dto) {
        if (isset($dto['photo_uuid']))
        $dto['photo_id'] = $this->findIdByUuid(FileStorage::query(), $dto['photo_uuid']);

        if (isset($dto['patrol_schedule_area_report_uuid']))
        $dto['patrol_schedule_area_report_id'] = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $dto['patrol_schedule_area_report_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'photo_uuid' => ['required_without:photo_id', 'uuid', new ExistsUuid(new FileStorage())],
            'photo_id' => ['nullable', 'integer'],
            'patrol_schedule_area_report_uuid' => [ 'required_without:patrol_schedule_area_report_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],
            'patrol_schedule_area_report_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'photo_uuid.required' => "Photo required!",
            'patrol_schedule_area_report_uuid.required' => "Patrol Schedule Area Report required!"
        ];
    }

}



