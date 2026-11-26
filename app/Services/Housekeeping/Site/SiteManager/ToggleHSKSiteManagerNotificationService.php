<?php

namespace App\Services\Housekeeping\Site\SiteManager;

use App\Models\User;
use App\Models\Site;
use App\Models\Housekeeping\Site\SiteManager;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ToggleHSKSiteManagerNotificationService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $site_manager = SiteManager::where('manager_id', $dto['manager_id'])->where('site_id', $dto['site_id'])->first();
        SiteManager::where('manager_id', $dto['manager_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_manager->is_receive_whatsapp_notifications
        ]);

        $this->results['data'] = [];
        $this->results['message'] = "Site Manager Notification successfully toggled";
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['manager_uuid']))
            $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);

        return $dto;
    }

    public function rules($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],

            'manager_id' => ['nullable', 'integer', new ExistsId(new User)],
            'manager_uuid' => ['required_without:manager_id', 'uuid', new ExistsUuid(new User)],
        ];
    }
}
