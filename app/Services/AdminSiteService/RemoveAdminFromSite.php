<?php
namespace App\Services\AdminSiteService;

use App\Models\AdminIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveAdminFromSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        AdminIsInChargeOfSite::where('admin_id', $dto['admin_id'])->where('site_id', $dto['site_id'])->delete();

        $this->results['message'] = "admin successfully removed";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        $dto['admin_id'] = $this->findIdByUuid(User::query(), $dto['admin_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'admin_uuid' => [ 'required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites')]
        ];
    }

}



