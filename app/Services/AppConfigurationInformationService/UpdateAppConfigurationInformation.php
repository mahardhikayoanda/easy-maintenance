<?php
namespace App\Services\AppConfigurationInformationService;

use App\Models\GlobalParameter;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateAppConfigurationInformation extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $global_parameter = GlobalParameter::find($dto['app_configuration_information_id']);

        $global_parameter->value = $dto['value'] ?? $global_parameter->value;

        $this->prepareAuditUpdate($global_parameter);

        $global_parameter->save();

        $this->results['message'] = "App configuration information successfully updated";
        $this->results['data'] = $global_parameter;
    }

    public function prepare ($dto) {
        $dto['app_configuration_information_id'] = $this->findIdByUuid(GlobalParameter::query(), $dto['app_configuration_information_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'app_configuration_information_uuid' => ['required', 'uuid', new ExistsUuid('global_parameters')],
            'value' => ['required'],
        ];
    }

}



