<?php
namespace App\Services\SiteAssetService;

use App\Models\Area;
use App\Models\AssetBrand;
use App\Models\AssetSubCategory;
use App\Models\AssetCategory;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteAsset::where('deleted_at',null)
        ->with('site','assetFile.file','assetImage.photo','assetBrand','assetCategory','assetSubCategory','siteAssetHandlingType.maintenanceAssetHandlingType');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('asset_type','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('asset_location','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $model->whereHas('site', function ($q) use ($dto) {
                $q->whereIn('id', $dto['site_id_in']);
            });
        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] != '') {
            $model->whereHas('areaSiteAsset', function ($q) use ($dto) {
                $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
                $q->where('area_id', $area_id);
            });
        }

        if (isset($dto['site_uuid']) and $dto['site_uuid'] != 'null') {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where( 'site_id', $site_id );
        }

        if (isset($dto['asset_brand_uuid'])) {
            $asset_brand_id = $this->findIdByUuid(AssetBrand::query(), $dto['asset_brand_uuid']);
            $model->where( 'asset_brand_id', $asset_brand_id );
        }

        if (isset($dto['asset_category_uuid'])) {
            $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
            $model->where( 'asset_category_id', $asset_category_id );
        }

        if (isset($dto['asset_sub_category_uuid'])) {
            $asset_sub_category_id = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
            $model->where( 'asset_sub_category_id', $asset_sub_category_id );
        }

        if (isset($dto['site_asset_uuid']) and $dto['site_asset_uuid'] != '') {
            $model->where('uuid', $dto['site_asset_uuid']);
            $data = $model->first();
        } elseif (isset($dto['qr_string']) and $dto['qr_string'] != '') {
            $model->where( 'qr_string', $dto['qr_string'] );
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Site asset successfully fetch";
        $this->results['data'] = $data;

    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
