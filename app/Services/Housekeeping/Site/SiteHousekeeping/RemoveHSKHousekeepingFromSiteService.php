<?php

namespace App\Services\Housekeeping\Site\SiteHousekeeping;

use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveHSKHousekeepingFromSiteService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        SiteHousekeeping::where('housekeeping_id', $dto['housekeeping_id'])
            ->where('site_id', $dto['site_id'])
            ->delete();

        $this->results['message'] = "Housekeeping successfully removed";
        $this->results['data'] = [];
    }

    private function prepare($dto)
    {
        $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'housekeeping_uuid' => ['required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')]
        ];
    }
}