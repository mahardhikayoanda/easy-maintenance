<?php
namespace App\Services\CustomerServiceSiteService;

use App\Exceptions\CustomException;
use App\Models\CustomerServiceIsInChargeOfSite;
use App\Models\Site;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddCustomerServiceToSite extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( CustomerServiceIsInChargeOfSite::where('customer_service_id', $dto['customer_service_id'])->where('site_id', $dto['site_id'])->first() == null ) {
            CustomerServiceIsInChargeOfSite::insert([
                'customer_service_id' => $dto['customer_service_id'],
                'site_id' => $dto['site_id'],
            ]);
            $message = "Customer service successfully addded";
        } else {
            throw new CustomException('Customer service already assigned', 400);
        }

        $this->results['message'] = $message;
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

    public function messages ($dto) {
        return [
            'customer_service_uuid.required' => "CustomerService required!",
            'site_uuid.required' => "Site required!"
        ];
    }

}



