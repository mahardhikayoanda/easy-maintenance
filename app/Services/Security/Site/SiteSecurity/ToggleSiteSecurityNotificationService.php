<?php

namespace App\Services\Security\Site\SiteSecurity;

use App\Models\User;
use App\Models\Site;
use App\Models\Security\Site\SiteSecurity;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ToggleSiteSecurityNotificationService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $site_security = SiteSecurity::where('security_id', $dto['security_id'])->where('site_id', $dto['site_id'])->first();
        SiteSecurity::where('security_id', $dto['security_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_security->is_receive_whatsapp_notifications
        ]);

        $this->results['data'] = [];
        $this->results['message'] = "Site Security Notification successfully toggled";
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['security_uuid']))
            $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);

        return $dto;
    }

    public function rules($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],

            'security_id' => ['nullable', 'integer', new ExistsId(new User)],
            'security_uuid' => ['required_without:security_id', 'uuid', new ExistsUuid(new User)],
        ];
    }
}
