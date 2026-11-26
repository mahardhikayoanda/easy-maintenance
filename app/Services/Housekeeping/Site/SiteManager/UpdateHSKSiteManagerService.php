<?php

namespace App\Services\Housekeeping\Site\SiteManager;

use App\Models\User;
use App\Models\Site;
use App\Models\Housekeeping\Site\SiteManager;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateHSKSiteManagerService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = SiteManager::where('site_id', $dto['site_id'])
            ->where('manager_id', $dto['manager_id'])
            ->first();

        if($model) {
            SiteManager::where('site_id', $dto['site_id'])
                ->where('manager_id', $dto['manager_id'])
                ->delete();
        }else {
            SiteManager::insert([
                'site_id' => $dto['site_id'],
                'manager_id' => $dto['manager_id'],
            ]);
        }

        $this->results['data'] = [];
        $this->results['message'] = "Site Manager successfully updated";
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
