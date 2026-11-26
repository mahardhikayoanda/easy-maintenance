<?php
namespace App\Services\HandlingTypeTemplateItemService;

use App\Models\HandlingTypeTemplate;
use App\Models\HandlingTypeTemplateItem;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ReOrderHandlingTypeTemplateItem extends DefaultService implements ServiceInterface {


    public function process ($dto) {
        $dto = $this->prepare($dto);

        foreach ($dto['handling_type_template_items'] as $index => $value) {
            HandlingTypeTemplateItem::where("uuid", $value['uuid'])
            ->where("handling_type_template_id", $dto['handling_type_template_id'])
            ->update([
                "row_index" => $index+1
            ]);
        }

        $this->results['message'] = "Handling type item template successfully reordered";
        $this->results['data'] = [];
    }

    public function prepare ($dto) {
        $dto['handling_type_template_id'] = $this->findIdByUuid(HandlingTypeTemplate::query(), $dto['handling_type_template_uuid']);
       return $dto;
    }

    public function rules ($dto) {
        return [
            'handling_type_template_uuid' => ['required','uuid', new ExistsUuid('handling_type_templates')],
            "handling_type_template_items" => ['required','array']
        ];
    }
}
