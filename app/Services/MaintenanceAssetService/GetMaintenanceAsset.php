<?php
namespace App\Services\MaintenanceAssetService;

use App\Models\MaintenanceAsset;
use App\Models\MaintenanceSchedule;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMaintenanceAsset extends DefaultService implements ServiceInterface {


    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = MaintenanceAsset::where('deleted_at',null)
        ->with('maintenanceSchedule','approvedBy','rejectedBy','maintenanceAssetStatus','siteAsset','technician','maintenanceAssetComplaintInformation.maintenanceAssetComplaintImage.photo');

        $model->orderBy($dto['sort_by'],$dto['sort_type']);

        if (isset($dto['with_asset_detail'])) {
            $model->with('siteAsset.site','siteAsset.assetFile.file','siteAsset.assetImage.photo','siteAsset.assetBrand','siteAsset.assetCategory','siteAsset.assetSubCategory');
        }

        if (isset($dto['technician_id_history'])) {
            $model->where('technician_id',$dto['technician_id_history']);
        }

        $model->whereHas('maintenanceSchedule', function ($q) use ($dto) {

            if (isset($dto['date_filter'])) {
                $date = explode('_',$dto['date_filter']);
                $date1 = $date[0];
                $date2 = $date[1];
                $q->where('datetime','>=',$date1)->where('datetime','<=',$date2+86400);
            }

            if (isset($dto['month_filter'])) {
                $month = explode(',',$dto['month_filter']);
                $q->where(function ($q) use ($month) {
                    foreach ($month as $row) {
                        $q->orWhere(function ($q) use ($row) {
                            $date = explode('_',$row);
                            $date1 = $date[0];
                            $date2 = $date[1];
                            $q->where('datetime', '>=', $date1)->where('datetime', '<=', $date2+86400);
                        });
                    }
                });
            }

            if (isset($dto['year_filter'])) {
                $date = explode('_',$dto['year_filter']);
                $date1 = $date[0];
                $date2 = $date[1];
                $q->where('datetime','>=',$date1)->where('datetime','<=',$date2+86400);
            }

            if (isset($dto['maintenance_type_id'])) {
                $q->where('maintenance_type_id',$dto['maintenance_type_id']);
            }

            if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
                $q->whereIn('site_id', $dto['site_id_in']);
            }

            if (isset($dto['technician_id'])) {
                $q->whereHas('technicianWhoInChargeOfMaintenance', function ($q) use ($dto) {
                    $q->where('technician_id', $dto['technician_id']);
                });
            }
        });

        if (isset($dto['maintenance_asset_status_id'])) {
            $model->where('maintenance_asset_status_id',$dto['maintenance_asset_status_id']);
        }

        if (isset($dto['sort_by']) or isset($dto['sort_type'])) {
            $model->orderBy( ($dto['sort_by'] ?? 'created_at') , ($dto['sort_type'] ?? 'desc') );
        }

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['maintenance_schedule_uuid']) ) {
            $maintenance_schedule_id = $this->findIdByUuid(MaintenanceSchedule::query(), $dto['maintenance_schedule_uuid']);
            $model->where('maintenance_schedule_id', $maintenance_schedule_id);
        }

        if (isset($dto['site_asset_uuid']) ) {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
            $model->where('site_asset_id', $site_asset_id);
        }

        if (isset($dto['maintenance_asset_uuid']) and $dto['maintenance_asset_uuid'] != '') {
            $model->where( 'uuid', $dto['maintenance_asset_uuid'] );
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Maintenance asset successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }


    public function rules ($dto) {
        return [];
    }

}
