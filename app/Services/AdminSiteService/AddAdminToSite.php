<?php
namespace App\Services\AdminSiteService;

use App\Exceptions\CustomException;
use App\Models\AdminIsInChargeOfSite;
use App\Models\ManagerIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddAdminToSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( AdminIsInChargeOfSite::where('admin_id', $dto['admin_id'])->where('site_id', $dto['site_id'])->first() == null ) {
            AdminIsInChargeOfSite::insert([
                'admin_id' => $dto['admin_id'],
                'site_id' => $dto['site_id'],
            ]);
            $message = "Manager successfully addded";
        } else {
            throw new CustomException('admin already assigned', 400);
        }

        $this->results['message'] = $message;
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

    public function messages ($dto) {
        return [
            'admin_uuid.required' => "Manager required!",
            'site_uuid.required' => "Site required!"
        ];
    }

}



