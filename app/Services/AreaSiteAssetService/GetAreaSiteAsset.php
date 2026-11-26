<?php
namespace App\Services\AreaSiteAssetService;

use App\Models\Area;
use App\Models\AreaSiteAsset;
use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\SiteAsset;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetAreaSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = AreaSiteAsset::where('deleted_at',null)->with('area','siteAsset.assetCategory','siteAsset.assetSubCategory');


        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('area.site', function ($q) use ($dto) {
                $q->whereIn('site_id', $dto['site_id_in']);
            });
        }

        if (isset($dto['asset_category_uuid'])) {
            $model->whereHas('siteAsset', function ($q) use ($dto) {
                $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
                $q->where('asset_category_id', $asset_category_id);
            });
        }


        if (isset($dto['asset_sub_category_uuid'])) {
            $model->whereHas('siteAsset', function ($q) use ($dto) {
                $asset_sub_category_id = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
                $q->where('asset_sub_category_id', $asset_sub_category_id);
            });
        }

        if (isset($dto['asset_sub_category_uuid'])) {

        }

        if (isset($dto['area_uuid'])) {
            $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
            $model->where('area_id', $area_id);
        }

        if (isset($dto['site_asset_uuid'])) {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
            $model->where('site_asset_id', $site_asset_id);
        }

        if (isset($dto['area_site_asset_uuid']) and $dto['area_site_asset_uuid'] != '') {
            $model->where( 'uuid', $dto['area_site_asset_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Area site asset successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
