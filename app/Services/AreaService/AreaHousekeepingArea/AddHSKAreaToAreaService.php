<?php
namespace App\Services\AreaService\AreaHousekeepingArea;

use App\Exceptions\CustomException;
use App\Models\Area;
use App\Models\AreaHousekeepingArea;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddHSKAreaToAreaService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if (AreaHousekeepingArea::where('area_id', $dto['area_id'])->where('housekeeping_area_id', $dto['housekeeping_area_id'])->first() == null ) {
            AreaHousekeepingArea::insert([
                'area_id' => $dto['area_id'],
                'housekeeping_area_id' => $dto['housekeeping_area_id'],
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
        $dto['housekeeping_area_id'] = $this->findIdByUuid(HSKArea::query(), $dto['housekeeping_area_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => [ 'required', 'uuid', new ExistsUuid(new Area)],
            'housekeeping_area_uuid' => [ 'required', 'uuid', new ExistsUuid(new HSKArea)]
        ];
    }

    public function messages ($dto) {
        return [
            'area_uuid.required' => "Area required!",
            'housekeeping_area_uuid.required' => "Housekeeping Area required!"
        ];
    }

}
