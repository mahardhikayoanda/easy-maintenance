<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHSKCheckUpItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        app('DeleteHSKCheckUpItemService')->execute([
            'check_up_item_id' => $dto['check_up_item']->id,
            'version' => $dto['version'],
        ], true);

        foreach($dto['check_up_item']->checkUpItemConditions as $condition) {
            app('DeleteHSKCheckUpItemConditionService')->execute([
                'check_up_item_id' => $dto['check_up_item']->id,
                'condition' => $condition->condition
            ], true);
        }

        if ($dto['check_up_item']->checkUpTemplateItems->isNotEmpty()) {
            foreach($dto['check_up_item']->checkUpTemplateItems as $template_item) {
                app('DeleteHSKCheckUpTemplateItemService')->execute([
                    'check_up_template_item_id' => $template_item->check_up_template_item_id,
                    'check_up_item_id' => $template_item->check_up_item_id,
                ], true);
            }
        }

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Item successfully removed.';
    }

    public function prepare($dto)
    {
        $dto['check_up_item'] = CheckUpItem::where('uuid', $dto['check_up_item_uuid'])
            ->with([
                'checkUpItemConditions',
                'checkUpTemplateItems',
            ])
            ->first();

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_item_uuid' => ['required', 'uuid', new ExistsUuid(new CheckUpItem)],
            'version' => ['required', 'integer'],
        ];
    }
}
