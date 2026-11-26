<?php
namespace App\Services\HandlingTypeTemplateService;

use App\Models\HandlingTypeTemplate;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHandlingTypeTemplate extends DefaultService implements ServiceInterface {


    public function process ($dto) {
        $dto = $this->prepare($dto);

        $handling_type_template = HandlingTypeTemplate::find($dto['handling_type_template_id']);

        $this->results['message'] = "Handling type template successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($handling_type_template, $dto);
    }

    public function prepare ($dto) {
        $dto['handling_type_template_id'] = $this->findIdByUuid(HandlingTypeTemplate::query(), $dto['handling_type_template_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'handling_type_template_uuid' => ['required', 'uuid', new ExistsUuid('users')]
        ];
    }

}
