<?php
namespace App\Services\CustomerServiceSiteService;

use App\Models\CustomerServiceIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveCustomerServiceFromSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        CustomerServiceIsInChargeOfSite::where('customer_service_id', $dto['customer_service_id'])->where('site_id', $dto['site_id'])->delete();

        $this->results['message'] = "CustomerService successfully removed";
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        $dto['customer_service_id'] = $this->findIdByUuid(User::query(), $dto['customer_service_uuid']);
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'customer_service_uuid' => [ 'required', 'uuid', new ExistsUuid('users')],
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites')]
        ];
    }

}



