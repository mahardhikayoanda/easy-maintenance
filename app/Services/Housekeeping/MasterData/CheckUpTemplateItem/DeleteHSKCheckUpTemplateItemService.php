<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplateItem;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\MasterData\CheckUpTemplate;
use App\Models\Housekeeping\MasterData\CheckUpTemplateItem;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteHSKCheckUpTemplateItemService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = CheckUpTemplateItem::where('check_up_item_id', $dto['check_up_item_id'])
            ->where('check_up_template_id', $dto['check_up_template_id'])
            ->first();

        if (!$model)
            throw new \Exception('Check Up Template Item not found.');

        CheckUpTemplateItem::where('check_up_item_id', $dto['check_up_item_id'])
            ->where('check_up_template_id', $dto['check_up_template_id'])
            ->delete();

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Template Item successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['check_up_item_uuid']))
            $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);

        if(isset($dto['check_up_template_uuid']))
            $dto['check_up_template_id'] = $this->findIdByUuid(CheckUpTemplate::query(), $dto['check_up_template_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_item_id' => ['nullable', 'integer', new ExistsId(new CheckUpItem)],
            'check_up_item_uuid' => ['required_without:check_up_item_id', 'uuid', new ExistsUuid(new CheckUpItem)],
            
            'check_up_template_id' => ['nullable', 'integer', new ExistsId(new CheckUpTemplate)],
            'check_up_template_uuid' => ['required_without:check_up_template_id', 'uuid', new ExistsUuid(new CheckUpTemplate)],
        ];
    }
}
