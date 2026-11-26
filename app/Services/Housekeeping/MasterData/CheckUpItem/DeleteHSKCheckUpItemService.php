<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpItem::find($dto['check_up_item_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Item successfully deleted.';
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

            'version' => ['required', 'integer'],
        ];
    }
}
