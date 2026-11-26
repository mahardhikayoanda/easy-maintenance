<?php
namespace App\Services\ManagerSiteService;

use App\Models\ManagerIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ManagerSiteToggleNotification extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

       $site_manager = ManagerIsInChargeOfSite::where('manager_id', $dto['manager_id'])->where('site_id', $dto['site_id'])->first();
        ManagerIsInChargeOfSite::where('manager_id', $dto['manager_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_manager->is_receive_whatsapp_notifications
        ]);

        $this->results['message'] = "Site manager notification successfully updated";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [
            'manager_id' => [ 'required'],
            'site_id' => [ 'required'],
        ];
    }

}



