<?php
namespace App\Services\HandlingTypeTemplateItemService;

use App\Models\HandlingTypeTemplate;
use App\Models\HandlingTypeTemplateItem;
use App\Models\MaintenanceAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHandlingTypeTemplateItem extends DefaultService implements ServiceInterface {


    public function process ($dto) {
        $dto = $this->prepare($dto);

        HandlingTypeTemplateItem::where('maintenance_asset_handling_type_id',$dto['maintenance_asset_handling_type_id'])
        ->where('handling_type_template_id',$dto['handling_type_template_id'])
        ->delete();

        $this->results['message'] = "Handling type item template successfully removed";
        $this->results['data'] = [];
    }

    public function prepare ($dto) {
        $dto['maintenance_asset_handling_type_id'] = $this->findIdByUuid(MaintenanceAssetHandlingType::query(), $dto['maintenance_asset_handling_type_uuid']);
        $dto['handling_type_template_id'] = $this->findIdByUuid(HandlingTypeTemplate::query(), $dto['handling_type_template_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'maintenance_asset_handling_type_uuid' => ['required','uuid', new ExistsUuid('maintenance_asset_handling_types')],
            'handling_type_template_uuid' => ['required','uuid', new ExistsUuid('handling_type_templates')]
        ];
    }
}
