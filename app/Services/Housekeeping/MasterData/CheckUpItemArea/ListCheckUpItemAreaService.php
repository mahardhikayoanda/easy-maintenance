<?php
namespace App\Services\Housekeeping\MasterData\CheckUpItemArea;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\Housekeeping\MasterData\CheckUpItemArea;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListCheckUpItemAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        
        $model = CheckUpItemArea::with('area', 'checkUpItem')
        ->orderBy('area_id', 'ASC')
        ->orderBy('check_up_item_id', 'ASC');

        $model->whereHas('area', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['area_uuid'])) {
                $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
                $q->where('id', $area_id);
            }
        });

        $model->whereHas('checkUpItem', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['check_up_item_uuid'])) {
                $check_up_item_id = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
                $q->where('id', $check_up_item_id);
            }
        });

        if (isset($dto['area_id_in'])) {
            $model->whereIn('area_id', $dto['area_id_in']);
        }

        if (isset($dto['check_up_item_uuid'])) {
            $check_up_item_id = $this->findIdByUuid(CheckUpItem::query(), $dto['check_up_item_uuid']);
            $model->where('check_up_item_id', $check_up_item_id);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Check Up Item Area successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
