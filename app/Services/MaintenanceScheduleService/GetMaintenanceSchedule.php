<?php
namespace App\Services\MaintenanceScheduleService;

use App\Helpers\DateTime;
use App\Models\AssetCategory;
use App\Models\MaintenanceSchedule;
use App\Models\MaintenanceTitle;
use App\Models\MaintenanceType;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMaintenanceSchedule extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'datetime';
        $dto['sort_type'] = $dto['sort_type'] ?? 'asc';

        $model = MaintenanceSchedule::where('deleted_at',null)->with('site','maintenanceType','technicianWhoInChargeOfMaintenance.technician','maintenanceAsset.siteAsset','maintenanceAsset.technician','maintenanceAsset.technicianOnAssetMaintenance.technician');

        $model->orderBy($dto['sort_by'],$dto['sort_type']);
        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->whereHas('site',function ($q) use ($dto) {
                    $q->where('name','ILIKE','%'.$dto['search_param'].'%');
                });
                $q->orWhereHas('maintenanceAsset',function ($q) use ($dto) {
                    $q->whereHas('siteAsset',function ($q) use ($dto) {
                        $q->where('name','ILIKE','%'.$dto['search_param'].'%');
                    });
                });
            });
        }

        if (isset($dto['asset_category_uuid'])) {
            $model->whereHas('maintenanceAsset.siteAsset', function ($q) use ($dto) {
                $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
                $q->where('asset_category_id', $asset_category_id);
            });
        }

        if (isset($dto['is_ganti_sparepart']) and $dto['is_ganti_sparepart']!='') {
            $model->whereHas('maintenanceAsset.siteAsset', function ($q) use ($dto) {
                $q->where('is_ganti_sparepart', $dto['is_ganti_sparepart']);
            });
        }

        if (isset($dto['not_null_datetime'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('datetime','!=',null);
            });
        }

        if (isset($dto['site_asset_uuid'])) {
            $model->whereHas('maintenanceAsset', function ($q) use ($dto) {
                $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
                $q->where('site_asset_id', $site_asset_id);
            });
        }

        if (isset($dto['maintenance_type_id'])) {
            $model->where('maintenance_type_id',$dto['maintenance_type_id']);
        }

        if (isset($dto['maintenance_title_uuid'])) {
            $id = $this->findIdByUuid(MaintenanceTitle::query(), $dto['maintenance_title_uuid']);
            $model->where('maintenance_title_id', $id);
        }

        if (isset($dto['date_filter'])) {
            $date = explode('_',$dto['date_filter']);
            $date1 = $date[0];
            $date2 = $date[1];
            $model->where('datetime','>=',$date1)->where('datetime','<=',$date2+86400);
        }

        if (isset($dto['month_filter'])) {
            $month = explode(',',$dto['month_filter']);
            $model->where(function ($q) use ($month) {
                foreach ($month as $row) {
                    $q->orWhereMonth('datetime',$row);
                }
            });
        }

        if (isset($dto['year_filter'])) {
            $year = $dto['year_filter'];
            $model->whereYear('datetime', $year);
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        if (isset($dto['status']) and $dto['status'] != '') {
            $model->where('status', $dto['status']);
        }

        if (isset($dto['maintenance_type_id'])) {
            $model->where('maintenance_type_id', $dto['maintenance_type_id']);
        }

        if (isset($dto['technician_id'])) {
            $model->where(function ($q) use ($dto) {
                $q->where(function ($q) use ($dto) {
                    $q->whereHas('technicianWhoInChargeOfMaintenance', function ($q) use ($dto) {
                        $q->where('technician_id', $dto['technician_id']);
                    });
                    $q->whereHas('maintenanceAsset', function ($q) use ($dto) {
                        $q->where('technician_id', null);
                    });
                });

                $q->orWhereHas('maintenanceAsset', function ($q) use ($dto) {
                    $q->where('technician_id', $dto['technician_id']);
                });

            });

        }


        if (isset($dto['technician_uuid'])) {
            $model->whereHas('maintenanceAsset', function ($q) use ($dto) {
                $technician_id = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
                $q->where('technician_id', $technician_id);
            });
        }

        if (isset($dto['maintenance_date_range'])) {
            $date = explode(' to ', $dto['maintenance_date_range']);

            if (!isset($date[1])) {
                    $model->where(function ($q) use ($dto,$date) {
                        $date1 = $date[0];
                        $q->where(function($q) use ($date1) {
                            $q->where('datetime',">=",  $date1)->where('datetime','<', $date1+86400);
                        });
                        if (isset($dto['null_datetime'])) {
                            $q->orWhere('datetime', null);
                        }
                    });


            }else  {
                $model->where(function ($q) use ($dto,$date) {
                    $date1 = $date[0];
                    $q->where('datetime','>=',  $date1);
                    if (isset($dto['null_datetime'])) {
                        $q->orWhere('datetime', null);
                    }
                });
                $model->where(function ($q) use ($dto,$date) {
                    $date2 = $date[1];
                    $q->where('datetime','<',  $date2+86400);
                    if (isset($dto['null_datetime'])) {
                        $q->orWhere('datetime', null);
                    }
                });
            }
        }

        if (isset($dto['maintenance_status'])) {
            $model->where('status', $dto['maintenance_status']);
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        if (isset($dto['maintenance_type_uuid']) and $dto['maintenance_type_uuid'] != null) {
            $maintenance_type_id = $this->findIdByUuid(MaintenanceType::query(), $dto['maintenance_type_uuid']);
            $model->where('maintenance_type_id', $maintenance_type_id);
        }

        if (isset($dto['maintenance_schedule_uuid']) and $dto['maintenance_schedule_uuid'] != '') {
            $model->where( 'uuid', $dto['maintenance_schedule_uuid'] );
            if (isset($dto['is_get']))
            $data = $model->get();
            else
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination']) and ($dto['with_pagination'] == true or $dto['with_pagination'] == 'true' )) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Maintenance schedule successfully fetch";
        $this->results['data'] = $data;

    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
