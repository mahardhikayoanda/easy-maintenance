<?php
namespace App\Services\AssetCategoryService;

use App\Models\AssetCategory;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAssetCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = AssetCategory::where('deleted_at',null);

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['asset_category_uuid']) and $dto['asset_category_uuid'] != '') {
            $model->where('uuid', $dto['asset_category_uuid']);
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Asset category successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
