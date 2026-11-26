<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepTitle;

use App\Models\Housekeeping\Upkeep\UpkeepTitle;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepTitleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepTitle::find($dto['upkeep_title_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Upkeep Title successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['upkeep_title_uuid']))
            $dto['upkeep_title_id'] = $this->findIdByUuid(UpkeepTitle::query(), $dto['upkeep_title_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_title_id' => ['nullable', 'integer', new ExistsId(new UpkeepTitle)],
            'upkeep_title_uuid' => ['required_without:upkeep_title_id', 'uuid', new ExistsUuid(new UpkeepTitle)],

            'version' => ['required', 'integer'],
        ];
    }
}
