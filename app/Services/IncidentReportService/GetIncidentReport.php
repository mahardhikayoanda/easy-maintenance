<?php
namespace App\Services\IncidentReportService;

use App\Models\IncidentReport;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetIncidentReport extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['order_by'] = $dto['order_by'] ?? 'created_at';
        $dto['order_type'] = $dto['order_type'] ?? 'desc';

        $model = IncidentReport::where('deleted_at',null)->with('technician','manager','siteAsset.site','incidentReportImage.photo');
        $model->orderBy($dto['order_by'], $dto['order_type']);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('incident','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('siteAsset.site', function ($q) use ($dto) {
                $q->whereIn('id', $dto['site_id_in']);
            });
        }

        if (isset($dto['site_uuid'])) {
            $model->whereHas('siteAsset.site', function ($q) use ($dto) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('id', $site_id);
            });
        }

        if (isset($dto['technician_uuid'])) {
            $technician_id = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
            $model->where('technician_id', $technician_id);
        }

        if (isset($dto['manager_uuid'])) {
            $manager_id = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
            $model->where('manager_id', $manager_id);
        }

        if (isset($dto['site_asset_uuid'])) {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
            $model->where('site_asset_id', $site_asset_id);
        }

        if (isset($dto['incident_report_date_range'])) {
            $date = explode(' to ', $dto['incident_report_date_range']);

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

        if (isset($dto['incident_report_uuid']) and $dto['incident_report_uuid'] != '') {
            $model->where( 'uuid', $dto['incident_report_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Incident report successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
