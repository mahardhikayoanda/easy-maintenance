<?php
namespace App\Services\AssetBrandService;

use App\Models\AssetBrand;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAssetBrand extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = AssetBrand::where('deleted_at',null);


        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['asset_brand_uuid']) and $dto['asset_brand_uuid'] != '') {
            $model->where( 'uuid', $dto['asset_brand_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Asset brand successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
