<?php

namespace App\Services\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSCRVisitorCardService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = SCRVisitorCard::find($dto['visitor_card_id']);

        $model->site_id = $dto['site_id'] ?? $model->site_id;
        $model->card_number = $dto['card_number'] ?? $model->card_number;
        $model->card_type = $dto['card_type'] ?? $model->card_type;
        $model->download_count = $dto['download_count'] ?? $model->download_count;
        $model->qr_string = $dto['qr_string'] ?? $model->qr_string;

        $this->validateVersion($model, $dto['version']);
        $this->prepareAuditUpdate($model);

        $model->save();

        $this->results['data'] = $model;
        $this->results['message'] = 'Visitor Card successfully updated.';
    }

    public function prepare($dto)
    {
        $dto['visitor_card_id'] = $this->findIdByUuid(SCRVisitorCard::query(), $dto['visitor_card_uuid']);

        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        }

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['nullable', 'uuid', new ExistsUuid(new Site)],

            'card_number' => ['nullable'],
            'card_type' => ['nullable'],
            'download_count' => ['nullable']
        ];
    }
}
