<?php
namespace App\Services\Housekeeping\MasterData\CheckUpItemArea;

use App\Models\Area;
use App\Models\AreaHousekeepingArea;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class RemoveAreaFromCheckUpItemService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);
        
        // delete relation from housekeeping check up item areas
        $test = AreaHousekeepingArea::where('area_id', $dto['area_id'])->where('housekeeping_area_id', $dto['housekeeping_area_id'])->delete();

        $this->results['message'] = "Housekeeping Area successfully removed";
        $this->results['data'] = [];
    }

    private function prepare ($dto) {
        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
        $dto['housekeeping_area_id'] = $this->findIdByUuid(HSKArea::query(), $dto['housekeeping_area_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => [ 'required', 'uuid', new ExistsUuid(new Area)],
            'housekeeping_area_uuid' => [ 'required', 'uuid', new ExistsUuid(new HSKArea)]
        ];
    }

}
