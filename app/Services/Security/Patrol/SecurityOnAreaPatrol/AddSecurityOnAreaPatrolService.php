<?php
namespace App\Services\Security\Patrol\SecurityOnAreaPatrol;

use App\Exceptions\CustomException;
use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\Security\Patrol\SecurityOnAreaPatrol;
use App\Models\User;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddSecurityOnAreaPatrolService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if ( SecurityOnAreaPatrol::where('security_id', $dto['security_id'])->where('patrol_schedule_area_id', $dto['patrol_schedule_area_id'])->first() == null ) {
            SecurityOnAreaPatrol::insert([
                'security_id' => $dto['security_id'],
                'patrol_schedule_area_id' => $dto['patrol_schedule_area_id'],
            ]);
            $message = "Security successfully addded";
        } else {
            throw new CustomException('Security already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];

    }


    private function prepare ($dto) {
        if (isset($dto['security_uuid']))
        $dto['security_id'] = $this->findIdByUuid(User::query(), $dto['security_uuid']);

        if (isset($dto['patrol_schedule_area_uuid']))
        $dto['patrol_schedule_area_id'] = $this->findIdByUuid(PatrolScheduleArea::query(), $dto['patrol_schedule_area_uuid']);

        return $dto;
    }

    public function rules ($dto) {
        return [
            'security_uuid' => ['required_without:security_id', 'uuid', new ExistsUuid(new User())],
            'security_id' => ['nullable', 'integer'],
            'patrol_schedule_area_uuid' => [ 'required_without:patrol_schedule_area_id', 'uuid', new ExistsUuid(new PatrolScheduleArea())],
            'patrol_schedule_area_id' => ['nullable', 'integer']
        ];
    }

    public function messages ($dto) {
        return [
            'security_uuid.required' => "Security required!",
            'patrol_schedule_area_uuid.required' => "Patrol Schedule Area required!"
        ];
    }

}



