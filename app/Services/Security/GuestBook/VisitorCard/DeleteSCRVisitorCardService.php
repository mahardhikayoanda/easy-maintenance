<?php

namespace App\Services\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSCRVisitorCardService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = SCRVisitorCard::find($dto['visitor_card_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Visitor Card successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['visitor_card_uuid']))
            $dto['visitor_card_id'] = $this->findIdByUuid(SCRVisitorCard::query(), $dto['visitor_card_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'visitor_card_id' => ['nullable', 'integer', new ExistsId(new SCRVisitorCard)],
            'visitor_card_uuid' => ['required_without:visitor_card_id', 'uuid', new ExistsUuid(new SCRVisitorCard)],

            'version' => ['required', 'integer'],
        ];
    }
}
