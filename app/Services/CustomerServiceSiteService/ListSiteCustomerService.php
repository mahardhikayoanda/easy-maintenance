<?php
namespace App\Services\CustomerServiceSiteService;

use App\Models\AssetCategory;
use App\Models\CustomerServiceIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListSiteCustomerService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = CustomerServiceIsInChargeOfSite::with('customerService','site')->orderBy('site_id','asc')
        ->orderBy('customer_service_id', 'ASC')
        ->orderBy('site_id', 'ASC');

        $model->whereHas('customerService', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['customer_service_uuid'])) {
                $customer_service_id = $this->findIdByUuid(User::query(), $dto['customer_service_uuid']);
                $q->where('id', $customer_service_id);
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
        // $data = $model->get()->unique(function (Object $item) {
        //     return $item->customer_service_id.$item->site_id;
        // });

        $this->results['message'] = "Site customer_service successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
