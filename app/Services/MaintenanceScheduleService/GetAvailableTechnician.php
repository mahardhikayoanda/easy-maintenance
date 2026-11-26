<?php

namespace App\Services\MaintenanceScheduleService;

use App\Models\Site;
use App\Models\TechnicianIsInChargeOfSite;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetAvailableTechnician extends DefaultService implements ServiceInterface
{

    public function process($dto)
    {

        $dto = $this->prepare($dto);
        $dto['role_id_in'] = [2];

        // if (!have_permission('technician_akses_ke_semua_technician')) {
        $dto['user_id_in'] = TechnicianIsInChargeOfSite::where('site_id', $dto['site_id'])->pluck('technician_id')->toArray();
        // }

        if (isset($dto['absent_datetime']) and $dto['absent_datetime'] != '') {
            $user_ids = collect(DB::select("SELECT DISTINCT user_id from attendances where absent_schedule BETWEEN ? and (? + 86400) and deleted_at is null and absent_in is not null", [$dto['absent_datetime'], $dto['absent_datetime']]))->pluck('user_id')->toArray();
            $dto['user_id_in'] = (isset($dto['user_id_in'])) ? array_intersect($dto['user_id_in'], $user_ids) : $user_ids;
        }

        if (isset($dto['site_asset_uuid'])) {
            $dto['user_id_in'] = array_intersect($dto['user_id_in'], $dto['asset_category_technicians']);
        }

        $user = app('GetUser')->execute($dto);

        $this->results['message'] = "Techincian susccessfully fetched!";
        $this->results['data'] = $user['data'];
    }

    public function prepare($dto)
    {
        if (isset($dto['site_asset_uuid'])) {
            $dto['site_asset'] = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $dto['site_asset_uuid']
            ])['data'];

            $dto['asset_category_technicians'] = app('GetSiteAsset')->execute([
                'site_asset_uuid' => $dto['site_asset_uuid']
            ])['data']->assetCategory->technician->pluck('id')->toArray();
        } else {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        }

        $dto['site_id'] =  $dto['site_asset']->site->id ?? $dto['site_id'];

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_asset_uuid' => ['nullable', 'uuid', new ExistsUuid('site_assets')],
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
        ];
    }
}
