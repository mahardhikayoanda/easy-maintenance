<?php
namespace App\Services\HandlingTypeTemplateItemService;

use App\Models\HandlingTypeTemplate;
use App\Models\HandlingTypeTemplateItem;
use App\Models\MaintenanceAssetHandlingType;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHandlingTypeTemplateItem extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['order_by'] = $dto['order_by'] ?? 'created_at';
        $dto['order_type'] = $dto['order_type'] ?? 'asc';

        $model = HandlingTypeTemplateItem::with('handlingTypeTemplate','maintenanceAssetHandlingType');
        $model->orderBy($dto['order_by'],$dto['order_type']);

        $model->whereHas('maintenanceAssetHandlingType', function ($q) use ($dto) {
            $q->where('deleted_at',null);

            if (isset($dto['maintenance_asset_handling_type_uuid'])) {
                $maintenance_asset_handling_type_id = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
                $q->where('maintenance_asset_handling_type_id', $maintenance_asset_handling_type_id);
            }
        });

        $model->whereHas('handlingTypeTemplate', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['handling_type_template_uuid'])) {
                $handling_type_template_id = $this->findIdByUuid(HandlingTypeTemplate::query(), $dto['handling_type_template_uuid']);
                $q->where('id', $handling_type_template_id);
            }
        });

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Handling type template successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
