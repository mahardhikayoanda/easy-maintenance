<?php

namespace App\Services\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;

use App\Models\Housekeeping\Upkeep\UpkeepScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteUpkeepScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = UpkeepScheduleAreaComplaintInformation::find($dto['upkeep_complaint_information_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Upkeep Title successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['upkeep_complaint_information_uuid']))
            $dto['upkeep_complaint_information_id'] = $this->findIdByUuid(UpkeepScheduleAreaComplaintInformation::query(), $dto['upkeep_complaint_information_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'upkeep_complaint_information_id' => ['nullable', 'integer', new ExistsId(new UpkeepScheduleAreaComplaintInformation)],
            'upkeep_complaint_information_uuid' => ['required_without:upkeep_complaint_information_id', 'uuid', new ExistsUuid(new UpkeepScheduleAreaComplaintInformation)],

            'version' => ['required', 'integer'],
        ];
    }
}
