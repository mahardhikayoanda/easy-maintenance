<?php
namespace App\Services\HandlingTypeTemplateService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\HandlingTypeTemplate;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHandlingTypeTemplate extends DefaultService implements ServiceInterface {


    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = HandlingTypeTemplate::where('deleted_at',null)->with('site','assetCategory','assetSubCategory','handlingTypeTemplateItem');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        if (isset($dto['asset_category_uuid'])) {
            $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
            $model->where('asset_category_id', $asset_category_id);
        }

        if (isset($dto['asset_sub_category_uuid'])) {
            $asset_sub_category_id = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
            $model->where('asset_sub_category_id', $asset_sub_category_id);
        }

        if (isset($dto['handling_type_template_uuid']) and $dto['handling_type_template_uuid'] != '') {
            $model->where('uuid', $dto['handling_type_template_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Handling type template successfully fetched";
        $this->results['data'] = $data;
    }

}
