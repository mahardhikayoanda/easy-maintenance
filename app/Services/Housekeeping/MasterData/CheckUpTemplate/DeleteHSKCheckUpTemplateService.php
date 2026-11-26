<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplate;

use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpTemplate::find($dto['check_up_template_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Template successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['check_up_template_uuid']))
            $dto['check_up_template_id'] = $this->findIdByUuid(CheckUpTemplate::query(), $dto['check_up_template_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_template_id' => ['nullable', 'integer', new ExistsId(new CheckUpTemplate)],
            'check_up_template_uuid' => ['required_without:check_up_template_id', 'uuid', new ExistsUuid(new CheckUpTemplate)],

            'version' => ['required', 'integer'],
        ];
    }
}
