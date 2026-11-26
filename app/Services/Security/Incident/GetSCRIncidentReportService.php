<?php
namespace App\Services\Security\Incident;

use App\Models\Security\Incident\SCRIncidentReport;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSCRIncidentReportService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'created_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = SCRIncidentReport::where('deleted_at',null);
        $model->orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where(function ($q) use ($dto) {
                $q->where('incident','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('securityArea.areaLocation.site', function ($q) use ($dto) {
                $q->whereIn('id', $dto['site_id_in']);
            });
        }

        if (isset($dto['site_uuid'])) {
            $model->whereHas('securityArea.areaLocation.site', function ($q) use ($dto) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('id', $site_id);
            });
        }

        if (isset($dto['area_location_uuid'])) {
            $model->whereHas('securityArea.areaLocation', function ($q) use ($dto) {
                $area_location_id = $this->findIdByUuid(AreaLocation::query(), $dto['area_location_uuid']);
                $q->where('id', $area_location_id);
            });
        }

        if (isset($dto['area_uuid'])) {
            $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
            $model->where('scr_md_area_id', $area_id);
        }

        if (isset($dto['security_uuid'])) {
            $technician_id = $this->findIdByUuid(User::query(), $dto['security_uuid']);
            $model->where('technician_id', $technician_id);
        }

        if (isset($dto['manager_uuid'])) {
            $manager_id = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
            $model->where('manager_id', $manager_id);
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

        if (isset($dto['scr_incident_report_uuid']) and $dto['scr_incident_report_uuid'] != '') {
            $model->where( 'uuid', $dto['scr_incident_report_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Security incident report successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
