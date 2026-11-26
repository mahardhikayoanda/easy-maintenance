<?php

namespace App\Services\Housekeeping\Site\SiteHousekeeping;

use App\Models\User;
use App\Models\Site;
use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSiteHousekeepingService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = SiteHousekeeping::where('site_id', $dto['site_id'])
            ->where('housekeeping_id', $dto['housekeeping_id'])
            ->first();

        if($model) {
            // SiteHousekeeping::where('site_id', $dto['site_id'])
            //     ->where('housekeeping_id', $dto['housekeeping_id'])
            //     ->delete();

            $this->results['data'] = [];
            $this->results['response_code'] = 422;
            $this->results['error'] = true;
            $this->results['message'] = "Site Housekeeping already exists";
        }else {
            SiteHousekeeping::insert([
                'site_id' => $dto['site_id'],
                'housekeeping_id' => $dto['housekeeping_id'],
            ]);

            $this->results['data'] = [];
            $this->results['message'] = "Site Housekeeping successfully updated";
        }
    }

    public function prepare($dto)
    {
        if(isset($dto['site_uuid']))
            $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);

        if(isset($dto['housekeeping_uuid']))
            $dto['housekeeping_id'] = $this->findIdByUuid(User::query(), $dto['housekeeping_uuid']);

        return $dto;
    }

    public function rules($dto) {
        return [
            'site_id' => ['nullable', 'integer', new ExistsId(new Site)],
            'site_uuid' => ['required_without:site_id', 'uuid', new ExistsUuid(new Site)],

            'housekeeping_id' => ['nullable', 'integer', new ExistsId(new User)],
            'housekeeping_uuid' => ['required_without:housekeeping_id', 'uuid', new ExistsUuid(new User)],
        ];
    }
}
