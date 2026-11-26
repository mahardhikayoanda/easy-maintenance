<?php

namespace App\Services\Security\Site\SiteSecurity;

use App\Exceptions\CustomException;
use App\Models\User;
use App\Models\Site;
use App\Models\Security\Site\SiteSecurity;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddSCRSiteSecurityService extends DefaultService implements ServiceInterface 
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if (SiteSecurity::where('security_id', $dto['security_id'])->where('site_id', $dto['site_id'])->first() == null ) {
            SiteSecurity::insert([
                'security_id' => $dto['security_id'],
                'site_id' => $dto['site_id'],
            ]);
            $message = "Security successfully addded";
        } else {
            throw new CustomException('Security already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];
    }

    private function prepare ($dto) {
        $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'security_uuid' => [ 'required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites')]
        ];
    }

    public function messages ($dto) {
        return [
            'security_uuid.required' => "Security required!",
            'site_uuid.required' => "Site required!"
        ];
    }
    
}
