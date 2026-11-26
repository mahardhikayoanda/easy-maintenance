<?php
namespace App\Services\Security\Patrol\PatrolSchedule;

use App\Exceptions\CustomException;
use App\Models\FileStorage;
use App\Models\Security\Patrol\PatrolReportCondition;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\PatrolScheduleAreaReport;
use App\Models\Security\Patrol\PatrolScheduleAreaReportImage;
use App\Models\Security\Patrol\SecurityOnAreaPatrol;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\User;
use Carbon\Carbon;

class ReportPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        // return $this->results['data'] = $dto;

        // empty security on area patrol
        SecurityOnAreaPatrol::where('patrol_schedule_area_id', $dto['patrol_schedule_area']->id)->delete();
        foreach ($dto['security_on_patrol_uuids'] as $uuid){
            app('AddSecurityOnAreaPatrolService')->execute([
                'security_uuid' => $uuid,
                'patrol_schedule_area_uuid' => $dto['patrol_schedule_area_uuid']
            ], true);
        }

        foreach ($dto['reports'] as $report){
            // update patrol schedule area report remark (if any)
            app('UpdatePatrolScheduleAreaReportService')->execute([
                'patrol_schedule_area_report_uuid' => $report['patrol_schedule_area_report_uuid'],
                'remark' => $report['remark'],
                'version' => $report['version']
            ], true);

            // update condition
            $report_id = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $report['patrol_schedule_area_report_uuid']);
            PatrolReportCondition::where('patrol_schedule_area_report_id', $report_id)
                ->update(['is_checked' => false]);
            PatrolReportCondition::where('patrol_schedule_area_report_id', $report_id)
                ->where('condition', $report['condition'])
                ->update(['is_checked' => true]);

            // upsert photo
            if (isset($report['photo'])){
                if (isset($report['delete_photo_ids']) and count($report['delete_photo_ids']) > 0){
                    // delete photo
                    foreach ($report['delete_photo_ids'] as $photo_id){
                        app('RemovePatrolScheduleAreaReportImageService')->execute([
                            'photo_id' => $photo_id,
                            'patrol_schedule_area_report_uuid' => $report['patrol_schedule_area_report_uuid']
                        ], true);
                    }
                }

                if (isset($report['insert_photo_ids']) and count($report['insert_photo_ids']) > 0){
                    // insert photo
                    foreach ($report['insert_photo_ids'] as $photo_id){
                        app('AddPatrolScheduleAreaReportImageService')->execute([
                            'photo_id' => $photo_id,
                            'patrol_schedule_area_report_uuid' => $report['patrol_schedule_area_report_uuid'] 
                        ], true);
                    }
                }
            }

        }

        $data = PatrolScheduleArea::find($this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']));
        $data->status = 5;
        $data->finish_at = Carbon::now()->timestamp;
        $this->validateVersion($data, $dto['version']);
        $this->prepareAuditUpdate($data);
        $data->save();

        $this->results['data'] = $data;
        $this->results['message'] = "Patrol Schedule Area Report successfully updated";
    }

    public function prepare ($dto) 
    {
        $dto['patrol_schedule_area'] = PatrolScheduleArea::find($this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']));
        $dto['security'] = User::find($this->findIdByUuid(User::query(), $dto['security_uuid']));
        $dto['is_report_nullable'] = $dto['patrol_schedule_area']->patrolSchedule->site->is_report_nullable;

        if ($dto['security']->userRole->role_id !== 7)
        throw new CustomException('User is not security', 400);

        if (!in_array($dto['patrol_schedule_area']->patrolSchedule->site_id, $dto['security']->arrayOfSiteAccess()))
        throw new CustomException('Security is not in charge of this site', 400);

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
            
            $report_id = $this->findIdByUuid(PatrolScheduleAreaReport::query(), $report['patrol_schedule_area_report_uuid']);
            $old_photo_ids = PatrolScheduleAreaReportImage::where('patrol_schedule_area_report_id', $report_id)
            ->pluck('photo_id')->toArray();

            $dto['reports'][$index]['old_photo_ids'] = $old_photo_ids;

            $dto['reports'][$index]['delete_photo_ids'] = array_diff($dto['reports'][$index]['old_photo_ids'], $dto['reports'][$index]['input_photo_ids']);
            $dto['reports'][$index]['insert_photo_ids'] = array_diff($dto['reports'][$index]['input_photo_ids'], $dto['reports'][$index]['old_photo_ids']);
        }

        // security on patrol
        $dto['security_on_patrol_uuids'] = explode(',', $dto['securities']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_area_uuid' => ['required','uuid', new ExistsUuid(new PatrolScheduleArea())],
            'securities' => ['required','string'],
            'version' => ['required','integer'],
            'security_uuid' => ['required','uuid', new ExistsUuid(new User())],
        ];
    }

}
