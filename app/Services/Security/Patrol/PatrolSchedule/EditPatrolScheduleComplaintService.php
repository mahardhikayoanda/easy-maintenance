<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Exceptions\CustomException;
use App\Models\FileStorage;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class EditPatrolScheduleComplaintService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        foreach ($dto['patrol_schedule_areas'] as $item) {
            $patrol_schedule_area = PatrolScheduleArea::where('uuid', $item['uuid'])->first();
            if (isset($item['delete_security_ids'])){
                foreach ($item['delete_security_ids'] as $security_id){
                    app('RemoveSecurityOnAreaPatrolService')->execute([
                        'patrol_schedule_area_id' => $patrol_schedule_area->id,
                        'security_id' => $security_id
                    ], true);
                } 
            }

            if (isset($item['insert_security_ids'])){
                foreach ($item['insert_security_ids'] as $security_id){
                    app('AddSecurityOnAreaPatrolService')->execute([
                        'patrol_schedule_area_complaint_information_id' => $patrol_schedule_area->id,
                        'security_id' => $security_id
                    ], true);
                } 
            }

            if (isset($item['delete_complaint_photo_ids'])){
                foreach ($item['delete_complaint_photo_ids'] as $photo_id){
                    app('RemovePatrolScheduleAreaComplaintImageService')->execute([
                        'patrol_schedule_area_complaint_information_id' => $patrol_schedule_area->patrolScheduleAreaComplaintInformation[0]->id,
                        'photo_id' => $photo_id
                    ], true);
                } 
            }

            if (isset($item['insert_complaint_photo_ids'])){
                foreach ($item['insert_complaint_photo_ids'] as $photo_id){
                    app('AddPatrolScheduleAreaComplaintImageService')->execute([
                        'patrol_schedule_area_id' => $patrol_schedule_area->patrolScheduleAreaComplaintInformation[0]->id,
                        'photo_id' => $photo_id
                    ], true);
                } 
            }
        }

        $data = PatrolSchedule::find($this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']));

        $this->results['data'] = $data;
        $this->results['message'] = "Patrol Schedule successfully edited";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule'] = PatrolSchedule::find($this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']));
        $dto['security'] = User::find($this->findIdByUuid(User::query(), $dto['security_uuid']));

        if (!in_array($dto['patrol_schedule']->status, [1,4]))
        throw new CustomException('Status schedule invalid', 400);

        // if ($dto['security']->id !== $dto['patrol_schedule']->manager_id)
        // throw new CustomException('Security is not in charge of this patrol schedule', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        // prepare security
        foreach ($dto['patrol_schedule_areas'] as $index => $item){
            // upsert security
            $dto['patrol_schedule_areas'][$index]['input_security_ids'] = [];
            $dto['patrol_schedule_areas'][$index]['input_security_uuids'] = explode(',', $item['securitys']);
            $patrol_area = PatrolScheduleArea::find($this->findIdByUuid(PatrolScheduleArea::query(), $item['uuid']));

            $dto['patrol_schedule_areas'][$index]['old_security_ids'] = $patrol_area->securityOnAreaPatrol->pluck('security_id')->toArray();
            foreach ($dto['patrol_schedule_areas'][$index]['input_security_uuids'] as $uuid){
                array_push($dto['patrol_schedule_areas'][$index]['input_security_ids'], $this->findIdByUuid(User::query(), $uuid));
            }

            $dto['patrol_schedule_areas'][$index]['insert_security_ids'] = array_diff($dto['patrol_schedule_areas'][$index]['input_security_ids'], $dto['patrol_schedule_areas'][$index]['old_security_ids']);
            $dto['patrol_schedule_areas'][$index]['delete_security_ids'] = array_diff($dto['patrol_schedule_areas'][$index]['old_security_ids'], $dto['patrol_schedule_areas'][$index]['input_security_ids']);


            // upsert photo complaint
            $dto['patrol_schedule_areas'][$index]['input_complaint_photo_ids'] = [];
            $dto['patrol_schedule_areas'][$index]['input_complaint_photo_uuids'] = explode(',', $item['photo']);
            $patrol_area_complaint_photos = $patrol_area->patrolScheduleAreaComplaintInformation[0]->patrolScheduleAreaComplaintImages;


            $dto['patrol_schedule_areas'][$index]['old_complaint_photo_ids'] = $patrol_area_complaint_photos->pluck('photo_id')->toArray();
            foreach ($dto['patrol_schedule_areas'][$index]['input_complaint_photo_uuids'] as $uuid){
                array_push($dto['patrol_schedule_areas'][$index]['input_complaint_photo_ids'], $this->findIdByUuid(FileStorage::query(), $uuid));
            }

            $dto['patrol_schedule_areas'][$index]['insert_complaint_photo_ids'] = array_diff($dto['patrol_schedule_areas'][$index]['input_complaint_photo_ids'], $dto['patrol_schedule_areas'][$index]['old_complaint_photo_ids']);
            $dto['patrol_schedule_areas'][$index]['delete_complaint_photo_ids'] = array_diff($dto['patrol_schedule_areas'][$index]['old_complaint_photo_ids'], $dto['patrol_schedule_areas'][$index]['input_complaint_photo_ids']);

        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_uuid' => ['required','uuid', new ExistsUuid(new PatrolSchedule())],
            // 'security_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
