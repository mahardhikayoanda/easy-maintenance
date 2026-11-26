<?php
namespace App\Services\TechnicianSiteService;

use App\Models\TechnicianIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveTechnicianFromSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        TechnicianIsInChargeOfSite::where('technician_id', $dto['technician_id'])->where('site_id', $dto['site_id'])->delete();

        $this->results['message'] = "Technician successfully removed";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        $dto['technician_id'] = $this->findIdByUuid(User::query(), $dto['technician_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'technician_uuid' => [ 'required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites')]
        ];
    }

}



