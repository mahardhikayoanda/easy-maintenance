<?php

namespace App\Services\UserService;

use App\Libraries\Wablas;
use App\Models\FileStorage;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CheckIfUserCanReceiveNotification extends DefaultService implements ServiceInterface
{

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $this->results['message'] = "";
        $this->results['data'] = $this->checkUserSite($dto);
    }

    public function prepare($dto)
    {
        $dto['user'] = app('GetUser')->execute([
            'user_uuid' => $dto['user_uuid']
        ])['data'];

        $dto['site_id'] =  $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        return $dto;
    }

    public function checkUserSite($dto)
    {
        if ($dto['user']->userRole->role_id == 1) {
            return true;
        }

        $array = [];
        $array = array_merge($array, $dto['user']->technicianIsInChargeOfSite->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->managerIsInChargeOfSite->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->adminIsInChargeOfSite->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->customerServiceIsInChargeOfSite->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->siteSecurities->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->siteHousekeepings->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->siteManagerSecurities->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());
        $array = array_merge($array, $dto['user']->siteManagerHousekeepings->where('is_receive_whatsapp_notifications',1)->pluck('site_id')->toArray());

        return in_array($dto['site_id'], $array);
    }

    public function rules($dto)
    {
        return [
            'user_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
        ];
    }
}
