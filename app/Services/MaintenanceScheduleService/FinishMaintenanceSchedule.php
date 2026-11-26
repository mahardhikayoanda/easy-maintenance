<?php
namespace App\Services\MaintenanceScheduleService;

use App\Exceptions\CustomException;
use App\Models\MaintenanceSchedule;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class FinishMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = MaintenanceSchedule::find($dto['maintenance_schedule_id']);


        $check_on_going_or_waiting =  $maintenance_schedule->maintenanceAsset->whereIn('maintenance_asset_status_id',[1,2])->first();
        if ($check_on_going_or_waiting == null) {
            $check_pending =  $maintenance_schedule->maintenanceAsset->where('maintenance_asset_status_id',3)->first();
            if ($check_pending == null) {
                $maintenance_schedule->status = 4;
            } else {
                $maintenance_schedule->status = 3;
                $maintenance_schedule->is_pending = true;
            }

            $this->prepareAuditUpdate($maintenance_schedule);
            $maintenance_schedule->save();
        } else {
            throw new CustomException("Harap selesaikan maintenance asset lainnya terlebih dahulu");
        }



        $this->results['message'] = "Maintenance done!";
        $this->results['data'] = $maintenance_schedule;
    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')],
        ];
    }



}
