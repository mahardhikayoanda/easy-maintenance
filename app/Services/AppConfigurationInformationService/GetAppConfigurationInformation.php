<?php
namespace App\Services\AppConfigurationInformationService;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use App\Models\GlobalParameter;

class GetAppConfigurationInformation extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = GlobalParameter::where('deleted_at',null)->where('type','app_configuration_information');

        if (isset($dto['search_param'])) {
            $model->where(function ($q) use ($dto) {
                $q->where('name','ILIKE','%'.$dto['search_param'].'%');
            });
        }

        if (isset($dto['code'])) {
            $model->where('code', $dto['code']);
        }

        if (isset($dto['app_configuration_information_uuid']) and $dto['app_configuration_information_uuid'] != '') {
            $model->where('uuid', $dto['app_configuration_information_uuid']);
            $data = $model->first();
        } else {

            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = "App configuration information successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}


