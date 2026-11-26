<?php
namespace App\Services\Security\Patrol\SecurityPatrolSchedule;

use App\Exceptions\CustomException;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\Security\Patrol\SecurityPatrolSchedule;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddSecurityPatrolScheduleService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( SecurityPatrolSchedule::where('security_id', $dto['security_id'])->where('patrol_schedule_id', $dto['patrol_schedule_id'])->first() == null ) {
            SecurityPatrolSchedule::insert([
                'security_id' => $dto['security_id'],
                'patrol_schedule_id' => $dto['patrol_schedule_id'],
            ]);
            $message = "Security successfully addded";
        } else {
            throw new CustomException('Security already assigned', 400);
        }
        $message = "Patrol Report Condition successfully addded";

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['patrol_schedule_uuid']))
        $dto['patrol_schedule_id'] = $this->findIdByUuid(PatrolSchedule::query(), $dto['patrol_schedule_uuid']);

        if (isset($dto['security_uuid']))
        $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);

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



