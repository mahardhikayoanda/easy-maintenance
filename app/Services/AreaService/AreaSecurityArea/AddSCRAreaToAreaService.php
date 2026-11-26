<?php
namespace App\Services\AreaService\AreaSecurityArea;

use App\Exceptions\CustomException;
use App\Models\Area;
use App\Models\AreaSecurityArea;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddSCRAreaToAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if (AreaSecurityArea::where('area_id', $dto['area_id'])->where('security_area_id', $dto['security_area_id'])->first() == null ) {
            AreaSecurityArea::insert([
                'area_id' => $dto['area_id'],
                'security_area_id' => $dto['security_area_id'],
            ]);
            $message = "Area successfully addded";
        } else {
            throw new CustomException('Area already assigned', 400);
        }

        $this->results['message'] = $message;
        $this->results['data'] = [];
    }

    private function prepare ($dto) {
        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        $dto['security_area_id'] = $this->findIdByUuid(SCRArea::query(), $dto['security_area_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => [ 'required', 'uuid', new ExistsUuid(new Area)],
            'security_area_uuid' => [ 'required', 'uuid', new ExistsUuid(new SCRArea)]
        ];
    }

    public function messages ($dto) {
        return [
            'area_uuid.required' => "Area required!",
            'security_area_uuid.required' => "Security Area required!"
        ];
    }

}
