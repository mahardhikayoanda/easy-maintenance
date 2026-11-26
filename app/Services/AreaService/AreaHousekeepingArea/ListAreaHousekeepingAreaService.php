<?php
namespace App\Services\AreaService\AreaHousekeepingArea;

use App\Models\Area;
use App\Models\AreaHousekeepingArea;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListAreaHousekeepingAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        
        $model = AreaHousekeepingArea::with('area', 'housekeepingArea')
        ->orderBy('area_id', 'ASC')
        ->orderBy('housekeeping_area_id', 'ASC');

        $model->whereHas('area', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['area_uuid'])) {
                $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
                $q->where('id', $area_id);
            }
        });

        $model->whereHas('housekeepingArea', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['housekeeping_area_uuid'])) {
                $housekeeping_area_id = $this->findIdByUuid(HSKArea::query(), $dto['housekeeping_area_uuid']);
                $q->where('id', $housekeeping_area_id);
            }
        });

        if (isset($dto['area_id_in'])) {
            $model->whereIn('area_id', $dto['area_id_in']);
        }

        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = "Area Housekeeping Area successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
