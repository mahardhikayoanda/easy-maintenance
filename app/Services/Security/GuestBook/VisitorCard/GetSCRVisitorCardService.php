<?php

namespace App\Services\Security\GuestBook\VisitorCard;

use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSCRVisitorCardService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = SCRVisitorCard::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('card_number','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $model->where('site_id', $site_id);
        }

        if (isset($dto['visitor_card_uuid']) and $dto['visitor_card_uuid'] != '') {
            $model->where('uuid', $dto['visitor_card_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Visitor Card successfully fetched.';
        $this->results['data'] = $data;
    }
}
