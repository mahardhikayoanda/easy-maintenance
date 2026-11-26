<?php

namespace App\Services\Security\MasterData\CheckUpTemplate;

use App\Models\Security\MasterData\CheckUpTemplate;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveSCRCheckUpTemplateService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        app('DeleteSCRCheckUpTemplateService')->execute([
            'check_up_template_id' => $dto['check_up_template']->id,
            'version' => $dto['version'],
        ], true);

        foreach($dto['check_up_template']->checkUpTemplateItems as $template_item) {
            app('DeleteSCRCheckUpTemplateItemService')->execute([
                'check_up_template_id' => $template_item->check_up_template_id,
                'check_up_item_id' => $template_item->check_up_item_id,
            ], true);
        }

        $this->results['data'] = [];
        $this->results['message'] = 'Check Up Template successfully removed.';
    }

    public function prepare($dto)
    {
        $dto['check_up_template'] = CheckUpTemplate::where('uuid', $dto['check_up_template_uuid'])
            ->with([
                'checkUpTemplateItems'
            ])
            ->first();

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'check_up_template_uuid' => ['required', 'uuid', new ExistsUuid(new CheckUpTemplate)],
            'version' => ['required', 'integer'],
        ];
    }
}
