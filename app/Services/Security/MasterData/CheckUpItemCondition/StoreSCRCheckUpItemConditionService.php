<?php

namespace App\Services\Security\MasterData\CheckUpItemCondition;

use App\Models\Security\MasterData\CheckUpItem;
use App\Models\Security\MasterData\CheckUpItemCondition;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSCRCheckUpItemConditionService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpItemCondition::insert([
            'check_up_item_id' => $dto['check_up_item_id'],
            'condition' => $dto['condition'],
            'index' => $dto['index'],
        ]);

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Item Condition successfully stored.';
    }

    public function prepare($dto)
    {
        if(isset($dto['check_up_item_uuid']))
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_item_id' => ['nullable', 'integer', new ExistsId(new CheckUpItem)],
            'check_up_item_uuid' => ['required_without:check_up_item_id', 'uuid', new ExistsUuid(new CheckUpItem)],

            'condition' => ['required', 'string'],
            'index' => ['required', 'integer'],
        ];
    }
}
