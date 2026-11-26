<?php
namespace App\Services\MaintenanceScheduleService;

use App\Exceptions\CustomException;
use App\Helpers\DateTime;
use App\Models\MaintenanceSchedule;
use App\Models\SiteAsset;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Rules\ExistsUuid;

class CheckIfAssetHaveSchedule extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $maintenance_schedule = MaintenanceSchedule::where('id', $dto['maintenance_schedule_id'])
        ->where('deleted_at'.null)
        ->whereHas('technicianWhoInChargeOfMaintenance', function ($q) use ($dto) {
            if (auth()->user()->userRole->role_id == 2 )
            $q->where('technician_id', $dto['technician_id']);

            $q->where('deleted_at'.null);
        })
        ->whereHas('maintenanceAsset', function ($q) use ($dto) {
            $q->whereIn('maintenance_asset_status_id', [1,2,3,4,5])
            ->where('site_asset_id',$dto['site_asset_id'])
            ->where('deleted_at',null);
        })
        ->with('maintenanceAsset', function ($q) use ($dto) {
            $q->where('site_asset_id',$dto['site_asset_id'])
            ->where('deleted_at',null);
        })
        ->whereIn('status', [1,2,3,4,5])
        ->where('datetime','<=', now()->timestamp + 7200);
        // ->subHour();
        if (auth()->user()->userRole->role_id != 2 and auth()->user()->userRole->role_id != 1) {
            $maintenance_schedule->whereIn('site_id', auth()->user()->arrayOfSiteAccess());
        }
        $maintenance_schedule = $maintenance_schedule->first();
        if ($maintenance_schedule == null) {
            throw new CustomException('Schedule not found',400);
        }

        if (!in_array($maintenance_schedule->maintenanceAsset[0]->technician_id,[null, $dto['technician_id']])
        and auth()->user()->userRole->role_id == 2) {
            throw new CustomException('Asset sedang dalam pengerjaan oleh teknisi lain');
        }

        if (isset($dto['with_site_asset_data'])) {
            $this->results['data'] = app('GetMaintenanceAsset')->execute([
               'maintenance_asset_uuid' => $maintenance_schedule->maintenanceAsset[0]->uuid,
               'with_asset_detail' => true
            ])['data'];

            if ($this->results['data'] == null) {
                throw new CustomException('Asset not found', 400);
            }
        } else {
            $this->results['data'] = true;
        }

        $this->results['message'] = "Asset successfully fetched";
    }

    public function prepare ($dto) {
        $dto['maintenance_schedule_id'] = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_schedule_uuid' => ['required', 'uuid', new ExistsUuid('maintenance_schedules')],
            'site_asset_uuid' => ['required', 'uuid', new ExistsUuid('site_assets')],
            'technician_uuid' => ['required', 'uuid', new ExistsUuid('users')]
        ];
    }

    public function messages ($dtos) {
        return [];
    }

}
