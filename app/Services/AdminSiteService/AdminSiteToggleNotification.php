<?php
namespace App\Services\AdminSiteService;

use App\Models\AdminIsInChargeOfSite;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AdminSiteToggleNotification extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

       $site_admin = AdminIsInChargeOfSite::where('admin_id', $dto['admin_id'])->where('site_id', $dto['site_id'])->first();
        AdminIsInChargeOfSite::where('admin_id', $dto['admin_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_admin->is_receive_whatsapp_notifications
        ]);

        $this->results['message'] = "Site admin notification successfully updated";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [
            'admin_id' => [ 'required'],
            'site_id' => [ 'required'],
        ];
    }

}



