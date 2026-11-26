<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Exceptions\CustomException;
use App\Models\FileStorage;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class EditUpkeepScheduleComplaintService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        foreach ($dto['upkeep_schedule_areas'] as $item) {
            $upkeep_schedule_area = UpkeepScheduleArea::where('uuid', $item['uuid'])->first();
            if (isset($item['delete_housekeeping_ids'])){
                foreach ($item['delete_housekeeping_ids'] as $housekeeping_id){
                    app('RemoveHousekeepingOnAreaUpkeepService')->execute([
                        'upkeep_schedule_area_id' => $upkeep_schedule_area->id,
                        'housekeeping_id' => $housekeeping_id
                    ], true);
                } 
            }

            if (isset($item['insert_housekeeping_ids'])){
                foreach ($item['insert_housekeeping_ids'] as $housekeeping_id){
                    app('AddHousekeepingOnAreaUpkeepService')->execute([
                        'upkeep_schedule_area_complaint_information_id' => $upkeep_schedule_area->id,
                        'housekeeping_id' => $housekeeping_id
                    ], true);
                } 
            }

            if (isset($item['delete_complaint_photo_ids'])){
                foreach ($item['delete_complaint_photo_ids'] as $photo_id){
                    app('RemoveUpkeepScheduleAreaComplaintImageService')->execute([
                        'upkeep_schedule_area_complaint_information_id' => $upkeep_schedule_area->upkeepScheduleAreaComplaintInformation[0]->id,
                        'photo_id' => $photo_id
                    ], true);
                } 
            }

            if (isset($item['insert_complaint_photo_ids'])){
                foreach ($item['insert_complaint_photo_ids'] as $photo_id){
                    app('AddUpkeepScheduleAreaComplaintImageService')->execute([
                        'upkeep_schedule_area_id' => $upkeep_schedule_area->upkeepScheduleAreaComplaintInformation[0]->id,
                        'photo_id' => $photo_id
                    ], true);
                } 
            }
        }

        $data = UpkeepSchedule::find($this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']));

        $this->results['data'] = $data;
        $this->results['message'] = "Upkeep Schedule approval successfully requested";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule'] = UpkeepSchedule::find($this->findIdByUuid(UpkeepSchedule::query(), $dto['upkeep_schedule_uuid']));
        $dto['housekeeping'] = User::find($this->findIdByUuid(User::query(), $dto['housekeeping_uuid']));

        if (!in_array($dto['upkeep_schedule']->status, [1,4]))
        throw new CustomException('Status schedule invalid', 400);

        // if ($dto['housekeeping']->id !== $dto['upkeep_schedule']->manager_id)
        // throw new CustomException('Housekeeping is not in charge of this upkeep schedule', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        // prepare housekeeping
        foreach ($dto['upkeep_schedule_areas'] as $index => $item){
            // upsert housekeeping
            $dto['upkeep_schedule_areas'][$index]['input_housekeeping_ids'] = [];
            $dto['upkeep_schedule_areas'][$index]['input_housekeeping_uuids'] = explode(',', $item['housekeepings']);
            $upkeep_area = UpkeepScheduleArea::find($this->findIdByUuid(UpkeepScheduleArea::query(), $item['uuid']));

            $dto['upkeep_schedule_areas'][$index]['old_housekeeping_ids'] = $upkeep_area->housekeepingOnAreaUpkeep->pluck('housekeeping_id')->toArray();
            foreach ($dto['upkeep_schedule_areas'][$index]['input_housekeeping_uuids'] as $uuid){
                array_push($dto['upkeep_schedule_areas'][$index]['input_housekeeping_ids'], $this->findIdByUuid(User::query(), $uuid));
            }

            $dto['upkeep_schedule_areas'][$index]['insert_housekeeping_ids'] = array_diff($dto['upkeep_schedule_areas'][$index]['input_housekeeping_ids'], $dto['upkeep_schedule_areas'][$index]['old_housekeeping_ids']);
            $dto['upkeep_schedule_areas'][$index]['delete_housekeeping_ids'] = array_diff($dto['upkeep_schedule_areas'][$index]['old_housekeeping_ids'], $dto['upkeep_schedule_areas'][$index]['input_housekeeping_ids']);


            // upsert photo complaint
            $dto['upkeep_schedule_areas'][$index]['input_complaint_photo_ids'] = [];
            $dto['upkeep_schedule_areas'][$index]['input_complaint_photo_uuids'] = explode(',', $item['photo']);
            $upkeep_area_complaint_photos = $upkeep_area->upkeepScheduleAreaComplaintInformation[0]->upkeepScheduleAreaComplaintImages;


            $dto['upkeep_schedule_areas'][$index]['old_complaint_photo_ids'] = $upkeep_area_complaint_photos->pluck('photo_id')->toArray();
            foreach ($dto['upkeep_schedule_areas'][$index]['input_complaint_photo_uuids'] as $uuid){
                array_push($dto['upkeep_schedule_areas'][$index]['input_complaint_photo_ids'], $this->findIdByUuid(FileStorage::query(), $uuid));
            }

            $dto['upkeep_schedule_areas'][$index]['insert_complaint_photo_ids'] = array_diff($dto['upkeep_schedule_areas'][$index]['input_complaint_photo_ids'], $dto['upkeep_schedule_areas'][$index]['old_complaint_photo_ids']);
            $dto['upkeep_schedule_areas'][$index]['delete_complaint_photo_ids'] = array_diff($dto['upkeep_schedule_areas'][$index]['old_complaint_photo_ids'], $dto['upkeep_schedule_areas'][$index]['input_complaint_photo_ids']);

        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_uuid' => ['required','uuid', new ExistsUuid(new UpkeepSchedule())],
            // 'housekeeping_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
