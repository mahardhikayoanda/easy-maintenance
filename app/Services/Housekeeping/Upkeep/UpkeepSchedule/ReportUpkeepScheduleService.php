<?php
namespace App\Services\Housekeeping\Upkeep\UpkeepSchedule;

use App\Exceptions\CustomException;
use App\Models\FileStorage;
use App\Models\Housekeeping\Upkeep\UpkeepReportCondition;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleArea;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReport;
use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaReportImage;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class ReportUpkeepScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        foreach ($dto['reports'] as $report){
            // update upkeep schedule area report remark (if any)
            app('UpdateUpkeepScheduleAreaReportService')->execute([
                'upkeep_schedule_area_report_uuid' => $report['upkeep_schedule_area_report_uuid'],
                'remark' => $report['remark'],
                'version' => $report['version']
            ], true);

            // update condition
            $report_id = $this->findIdByUuid(UpkeepScheduleAreaReport::query(), $report['upkeep_schedule_area_report_uuid']);
            UpkeepReportCondition::where('upkeep_schedule_area_report_id', $report_id)
                ->update(['is_checked' => false]);
            UpkeepReportCondition::where('upkeep_schedule_area_report_id', $report_id)
                ->where('condition', $report['condition'])
                ->update(['is_checked' => true]);

            // upsert photo
            if (isset($report['photo'])){
                if (isset($report['delete_photo_ids']) and count($report['delete_photo_ids']) > 0){
                    // delete photo
                    foreach ($report['delete_photo_ids'] as $photo_id){
                        app('RemoveUpkeepScheduleAreaReportImageService')->execute([
                            'photo_id' => $photo_id,
                            'upkeep_schedule_area_report_uuid' => $report['upkeep_schedule_area_report_uuid']
                        ], true);
                    }
                }

                if (isset($report['insert_photo_ids']) and count($report['insert_photo_ids']) > 0){
                    // insert photo
                    foreach ($report['insert_photo_ids'] as $photo_id){
                        app('AddUpkeepScheduleAreaReportImageService')->execute([
                            'photo_id' => $photo_id,
                            'upkeep_schedule_area_report_uuid' => $report['upkeep_schedule_area_report_uuid'] 
                        ], true);
                    }
                }
            }

        }

        $data = UpkeepScheduleArea::find($this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']));
        $data->status = 5;
        $data->finish_at = Carbon::now()->timestamp;
        $this->validateVersion($data, $dto['version']);
        $this->prepareAuditUpdate($data);
        $data->save();

        $this->results['data'] = $data;
        $this->results['message'] = "Upkeep Schedule Area Report successfully updated";
    }

    public function prepare ($dto) 
    {
        $dto['upkeep_schedule_area'] = UpkeepScheduleArea::find($this->findIdByUuid(UpkeepScheduleArea::query(), $dto['upkeep_schedule_area_uuid']));
        $dto['housekeeping'] = User::find($this->findIdByUuid(User::query(), $dto['housekeeping_uuid']));
        $dto['is_report_nullable'] = $dto['upkeep_schedule_area']->upkeepSchedule->site->is_report_nullable;

        if ($dto['housekeeping']->userRole->role_id !== 8)
        throw new CustomException('User is not housekeeping', 400);

        if (!in_array($dto['upkeep_schedule_area']->upkeepSchedule->site_id, $dto['housekeeping']->arrayOfSiteAccess()))
        throw new CustomException('Housekeeping is not in charge of this site', 400);

        $dto['datetime_start_today'] = Carbon::now()->startOfDay()->timestamp;

        // for upsert photo
        foreach ($dto['reports'] as $index => $report){
            if ($dto['is_report_nullable'] == 0 and !isset($report['photo']))
            throw new CustomException('Photo is required', 400);

            $dto['reports'][$index]['input_photo_ids'] = [];
            $input_photo_uuids = $dto['reports'][$index]['input_photo_uuids'] = explode(',', $report['photo']);
            foreach ($input_photo_uuids as $uuid){
                array_push($dto['reports'][$index]['input_photo_ids'], $this->findIdByUuid(FileStorage::query(), $uuid));
            }
            
            $report_id = $this->findIdByUuid(UpkeepScheduleAreaReport::query(), $report['upkeep_schedule_area_report_uuid']);
            $old_photo_ids = UpkeepScheduleAreaReportImage::where('upkeep_schedule_area_report_id', $report_id)
            ->pluck('photo_id')->toArray();

            $dto['reports'][$index]['old_photo_ids'] = $old_photo_ids;

            $dto['reports'][$index]['delete_photo_ids'] = array_diff($dto['reports'][$index]['old_photo_ids'], $dto['reports'][$index]['input_photo_ids']);
            $dto['reports'][$index]['insert_photo_ids'] = array_diff($dto['reports'][$index]['input_photo_ids'], $dto['reports'][$index]['old_photo_ids']);
        }

        // housekeeping on upkeep
        $dto['housekeeping_on_upkeep_uuids'] = explode(',', $dto['housekeepings']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'upkeep_schedule_area_uuid' => ['required','uuid', new ExistsUuid(new UpkeepScheduleArea())],
            'housekeeping_uuid' => ['required','uuid', new ExistsUuid(new User())],
            'housekeepings' => ['required','string'],
            'version' => ['required','integer'],
        ];
    }

}
