<?php

namespace App\Services\Security\Patrol\PatrolTitle;

use App\Models\Security\Patrol\PatrolTitle;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolTitleService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolTitle::find($dto['patrol_title_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Patrol Title successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['patrol_title_uuid']))
            $dto['patrol_title_id'] = $this->findIdByUuid(PatrolTitle::query(), $dto['patrol_title_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_title_id' => ['nullable', 'integer', new ExistsId(new PatrolTitle)],
            'patrol_title_uuid' => ['required_without:patrol_title_id', 'uuid', new ExistsUuid(new PatrolTitle)],

            'version' => ['required', 'integer'],
        ];
    }
}
