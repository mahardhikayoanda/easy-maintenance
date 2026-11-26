<?php
namespace App\Services\Security\MasterData\CheckUpItemArea;

use App\Models\Area;
use App\Models\AreaSecurityArea;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveAreaFromCheckUpItemService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        $test = AreaSecurityArea::where('area_id', $dto['area_id'])->where('security_area_id', $dto['security_area_id'])->delete();

        $this->results['message'] = "Security Area successfully removed";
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

}
