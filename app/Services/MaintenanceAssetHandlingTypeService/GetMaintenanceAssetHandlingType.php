<?php
namespace App\Services\MaintenanceAssetHandlingTypeService;

use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\MaintenanceAssetHandlingType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetMaintenanceAssetHandlingType extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = MaintenanceAssetHandlingType::where('deleted_at',null)->with('assetCategory','assetSubCategory');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('unit_of_measure','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
            });
        }
        if (isset($dto['maintenance_asset_handling_id_not_in'])) {
            $model->whereNotIn('id', $dto['maintenance_asset_handling_id_not_in']);
        }

        if (isset($dto['asset_category_uuid'])) {
            $asset_category_id = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
            $model->where('asset_category_id', $asset_category_id);
        }

        if (isset($dto['asset_sub_category_uuid'])) {
            $asset_sub_category_id = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
            $model->where('asset_sub_category_id', $asset_sub_category_id);
        }


        if (isset($dto['maintenance_asset_handling_type_uuid']) and $dto['maintenance_asset_handling_type_uuid'] != '') {
            $model->where( 'uuid', $dto['maintenance_asset_handling_type_uuid'] );
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "Maintenance asset handling type successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
