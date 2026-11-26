<?php
namespace App\Services\Security\Patrol\SecurityPatrolSchedule;

use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\SecurityPatrolSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveSecurityPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        SecurityPatrolSchedule::where('patrol_schedule_id', $dto['patrol_schedule_id'])
        ->where('security_id', $dto['security_id'])
        ->delete();

        $this->results['data'] = [];
        $this->results['message'] = "Security successfully removed from Patrol Schedule";
    }


    private function prepare ($dto) {
        if (isset($dto['patrol_schedule_uuid']))
        $dto['patrol_schedule_id'] = $this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'patrol_schedule_uuid' => [ 'required_without:patrol_schedule_id', 'uuid', new ExistsUuid(new PatrolSchedule())],
            'patrol_schedule_id' => ['nullable', 'integer'],
            'security_uuid' => [ 'required_without:security_id', 'uuid', new ExistsUuid(new User())],
            'security_id' => ['nullable', 'integer'],
        ];
    }

}



