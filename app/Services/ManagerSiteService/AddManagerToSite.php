<?php
namespace App\Services\ManagerSiteService;

use App\Exceptions\CustomException;
use App\Models\ManagerIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddManagerToSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( ManagerIsInChargeOfSite::where('manager_id', $dto['manager_id'])->where('site_id', $dto['site_id'])->first() == null ) {
            ManagerIsInChargeOfSite::insert([
                'manager_id' => $dto['manager_id'],
                'site_id' => $dto['site_id'],
            ]);
            $message = "Manager successfully addded";
        } else {
            throw new CustomException('Manager already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        $dto['manager_id'] = $this->findIdByUuid(User::query(), $dto['manager_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_uuid' => [ 'required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites')]
        ];
    }

    public function messages ($dto) {
        return [
            'manager_uuid.required' => "Manager required!",
            'site_uuid.required' => "Site required!"
        ];
    }

}



