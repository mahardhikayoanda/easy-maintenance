<?php
namespace App\Services\NotificationService;

use App\Models\Notification;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetNotification extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 25;
        $dto['page'] = $dto['page'] ?? 1;

        $model = Notification::where('deleted_at',null)
        ->orderBy('id','desc')
        ->where('is_active', 1)
        ->with(['user'])
        ->orderBy('created_at', 'desc');

        if (isset($dto['notification_type_id'])) {
            $model->where('notification_type_id',$dto['notification_type_id']);
        }

        if (isset($dto['is_read'])) {
            $model->where('is_read',$dto['is_read']);
        }

        if (isset($dto['user_uuid'])) {
            $user_id = $this->findIdByUuid(User::query(), $dto['user_uuid']);
            $model->where('user_id', $user_id);
        }

        if (isset($dto['notification_uuid']) and $dto['notification_uuid'] != '') {
            $model->where('uuid', $dto['notification_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['is_paginate']) && $dto['is_paginate'] == 'true') {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Notification successfully fetched";
        $this->results['data'] = $data;
    }

    public function rules ($dto) {
        return [
            'user_uuid' => ['nullable', 'uuid', new ExistsUuid('users')],
        ];
    }

}
