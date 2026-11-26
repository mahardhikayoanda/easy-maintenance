<?php
namespace App\Services\CustomerServiceSiteService;

use App\Models\CustomerServiceIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class CustomerServiceSiteToggleNotification extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

       $site_customer_service = CustomerServiceIsInChargeOfSite::where('customer_service_id', $dto['customer_service_id'])->where('site_id', $dto['site_id'])->first();
        CustomerServiceIsInChargeOfSite::where('customer_service_id', $dto['customer_service_id'])->where('site_id', $dto['site_id'])->update([
            'is_receive_whatsapp_notifications' => !$site_customer_service->is_receive_whatsapp_notifications
        ]);

        $this->results['message'] = "Site customer_service notification successfully updated";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [
            'customer_service_id' => [ 'required'],
            'site_id' => [ 'required'],
        ];
    }

}



