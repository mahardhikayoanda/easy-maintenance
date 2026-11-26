<?php

namespace App\Services\Security\Patrol\PatrolScheduleAreaComplaintInformation;

use App\Models\Security\Patrol\PatrolScheduleAreaComplaintInformation;
use App\Rules\ExistsId;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeletePatrolScheduleAreaComplaintInformationService extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);

        $model = PatrolScheduleAreaComplaintInformation::find($dto['patrol_complaint_information_id']);

        $this->validateVersion($model, $dto['version']);
        $this->activeAndRemoveData($model, $dto);

        $this->results['data'] = [];
        $this->results['message'] = 'Patrol Title successfully deleted.';
    }

    public function prepare($dto)
    {
        if(isset($dto['patrol_complaint_information_uuid']))
            $dto['patrol_complaint_information_id'] = $this->findIdByUuid(PatrolScheduleAreaComplaintInformation::query(), $dto['patrol_complaint_information_uuid']);

        return $dto;
    }

    public function rules($dto)
    {
        return [
            'patrol_complaint_information_id' => ['nullable', 'integer', new ExistsId(new PatrolScheduleAreaComplaintInformation)],
            'patrol_complaint_information_uuid' => ['required_without:patrol_complaint_information_id', 'uuid', new ExistsUuid(new PatrolScheduleAreaComplaintInformation)],

            'version' => ['required', 'integer'],
        ];
    }
}
