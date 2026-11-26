<?php
namespace App\Services\HandlingTypeTemplateItemService;

use App\Exceptions\CustomException;
use App\Helpers\Generate;
use App\Models\HandlingTypeTemplate;
use App\Models\HandlingTypeTemplateItem;
use App\Models\MaintenanceAssetHandlingType;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreHandlingTypeTemplateItem extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        if ( HandlingTypeTemplateItem::where('maintenance_asset_handling_type_id', $dto['maintenance_asset_handling_type_id'])
        ->where('handling_type_template_id', $dto['handling_type_template_id'])->first() == null ) {
            HandlingTypeTemplateItem::insert([
                'uuid' => Generate::uuid(),
                'maintenance_asset_handling_type_id' => $dto['maintenance_asset_handling_type_id'],
                'handling_type_template_id' => $dto['handling_type_template_id'],
                'row_index' => HandlingTypeTemplateItem::where('handling_type_template_id', $dto['handling_type_template_id'])->count() + 1
            ]);
        } else {
            throw new CustomException("Pengecekan sudah ada untuk template ini", 500);
        }

        $this->results['message'] = "Handling type template item successfully added";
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

    public function messages ($dto) {
        return [
            'maintenance_asset_handling_type_uuid.required' => "Tipe pengecekan required"
        ];
    }

}
