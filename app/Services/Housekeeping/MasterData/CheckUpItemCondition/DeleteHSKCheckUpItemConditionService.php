<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItemCondition;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\MasterData\CheckUpItemCondition;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKCheckUpItemConditionService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpItemCondition::where('check_up_item_id', $dto['check_up_item_id'])
            ->where('condition', $dto['condition'])
            ->first();

        if (!$model)
            throw new \Exception('Check Up Item Condition not found.');

        CheckUpItemCondition::where('check_up_item_id', $dto['check_up_item_id'])
            ->where('condition', $dto['condition'])
            ->delete();

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Item Condition successfully deleted.';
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
        ];
    }
}
