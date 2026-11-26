<?php
namespace App\Services\Housekeeping\MasterData\CheckUpItemArea;

use App\Exceptions\CustomException;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\MasterData\CheckUpItemArea;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class AddAreaToCheckUpItemService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto = $this->prepare($dto);

        if (CheckUpItemArea::where('area_id', $dto['area_id'])->where('check_up_item_id', $dto['check_up_item_id'])->first() == null ) {
            CheckUpItemArea::insert([
                'area_id' => $dto['area_id'],
                'check_up_item_id' => $dto['check_up_item_id'],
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
        $dto['check_up_item_id'] = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => [ 'required', 'uuid', new ExistsUuid(new Area)],
            'check_up_item_uuid' => [ 'required', 'uuid', new ExistsUuid(new CheckUpItem)]
        ];
    }

    public function messages ($dto) {
        return [
            'area_uuid.required' => "Area required!",
            'check_up_item_uuid.required' => "Check Up Item required!"
        ];
    }

}
