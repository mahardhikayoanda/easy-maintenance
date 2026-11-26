<?php
namespace App\Services\SiteAssetHandlingTypeService;

use App\Models\SiteAssetHandlingType;
use App\Models\MaintenanceAssetHandlingType;
use App\Models\SiteAsset;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListSiteAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteAssetHandlingType::with('siteAssset','maintenanceAssetHandlingType');

        $model->whereHas('maintenanceAssetHandlingType', function ($q) use ($dto) {
            $q->where('deleted_at',null);

            if (isset($dto['maintenance_asset_handling_type_id_not_in'])) {
                $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
                $q->where('id', $site_asset_id);
            }

            if (isset($dto['maintenance_asset_handling_type_uuid'])) {
                $maintenance_asset_handling_type_id = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
                $q->where('maintenance_asset_handling_type_id', $maintenance_asset_handling_type_id);
            }
        });

        $model->whereHas('siteAssset', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['site_asset_uuid'])) {
                $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
                $q->where('id', $site_asset_id);
            }
        });

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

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
