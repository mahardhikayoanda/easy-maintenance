<?php
namespace App\Services\HandlingTypeTemplateItemService;

use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateHandlingTypeTemplateItem extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $this->results['message'] = "";
        $this->results['data'] = [];
    }

    public function prepare ($dto) {
       return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
