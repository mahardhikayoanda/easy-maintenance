<?php

namespace App\Services\TechnicianSiteService;

use App\Models\TechnicianIsInChargeOfSite;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class TechnicianSiteToggleNotification extends DefaultService implements ServiceInterface
{

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $site_technician = TechnicianIsInChargeOfSite::where('technician_id', $dto['technician_id'])->where('site_id', $dto['site_id'])->first();
        TechnicianIsInChargeOfSite::where('technician_id', $dto['technician_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_technician->is_receive_whatsapp_notifications
        ]);

        $this->results['message'] = "Technician manager notification successfully updated";
        $this->results['data'] = [];
    }


    private function prepare($dto)
    {
        return $dto;
    }

    public function rules($dto)
    {
        return [
            'technician_id' => ['required'],
            'site_id' => ['required'],
        ];
    }
}
