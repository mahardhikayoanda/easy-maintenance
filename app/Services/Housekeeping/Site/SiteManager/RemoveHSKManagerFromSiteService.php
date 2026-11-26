<?php

namespace App\Services\Housekeeping\Site\SiteManager;

use App\Models\Housekeeping\Site\SiteManager;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHSKManagerFromSiteService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        SiteManager::where('manager_id', $dto['manager_id'])
            ->where('site_id', $dto['site_id'])
            ->delete();

        $this->results['message'] = "Manager successfully removed";
        $this->results['data'] = [];
    }

    private function prepare($dto)
    {
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'manager_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')]
        ];
    }
}
