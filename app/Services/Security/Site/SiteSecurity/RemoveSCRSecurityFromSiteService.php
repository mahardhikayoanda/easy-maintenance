<?php
namespace App\Services\Security\Site\SiteSecurity;

use App\Models\Security\Site\SiteSecurity;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveSCRSecurityFromSiteService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        SiteSecurity::where('security_id', $dto['security_id'])->where('site_id', $dto['site_id'])->delete();

        $this->results['message'] = "Security successfully removed";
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

}



