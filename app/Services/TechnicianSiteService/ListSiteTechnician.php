<?php
namespace App\Services\TechnicianSiteService;

use App\Models\AssetCategory;
use App\Models\TechnicianIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListSiteTechnician extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = TechnicianIsInChargeOfSite::with('technician','site')
        ->orderBy('technician_id', 'ASC')
        ->orderBy('site_id', 'ASC');

        $model->whereHas('technician', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['technician_uuid'])) {
                $technician_id = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
                $q->where('id', $technician_id);
            }
        });

        $model->whereHas('site', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['site_uuid'])) {
                $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
                $q->where('id', $site_id);
            }
        });

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereIn('site_id', $dto['site_id_in']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Site technician successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
