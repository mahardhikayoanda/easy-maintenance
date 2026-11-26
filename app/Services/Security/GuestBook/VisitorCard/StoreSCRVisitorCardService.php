<?php
namespace App\Services\Security\GuestBook\VisitorCard;

use App\Helpers\Generate;
use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Models\Site;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSCRVisitorCardService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $model = new SCRVisitorCard;

        $model->site_id = $dto['site_id'];
        $model->card_number = $dto['card_number'];
        $model->card_type = $dto['card_type'];
        $model->download_count = $dto['download_count'] ?? 0;
        $model->qr_string = $dto['qr_string'];

        $this->prepareAuditActive($model);
        $this->prepareAuditInsert($model);
        $model->save();

        $this->results['message'] = "Visitor Card successfully stored";
        $this->results['data'] = $model;
    }

    public function prepare ($dto) {
        if (isset($dto['site_uuid'])) {
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        }

        $dto['qr_string'] = Generate::generateRandomStringAndNumber(32);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],

            'card_number' => ['required'],
            'card_type' => ['required'],
            'download_count' => ['nullable']
        ];
    }

}
