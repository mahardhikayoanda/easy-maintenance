<?php

namespace App\Services\Housekeeping\MasterData\CheckUpItem;

use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHSKCheckUpItemService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        $dto['sort_by'] = $dto['sort_by'] ?? 'updated_at';
        $dto['sort_type'] = $dto['sort_type'] ?? 'desc';

        $model = CheckUpItem::orderBy($dto['sort_by'], $dto['sort_type']);

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        if (isset($dto['search_param']) and $dto['search_param'] != null) {
            $model->where('title','ILIKE','%'.$dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$dto['search_param'].'%');
        }

        if (isset($dto['area_uuid']) and $dto['area_uuid'] != null) {
            $model->whereHas('checkUpItemAreas', function ($query) use ($dto) {
                $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
                $query->where('area_id', $area_id);
            });
        }

        if (isset($dto['status']) and $dto['status'] != null) {
            $model->where('status', $dto['status']);
        }

        if (isset($dto['check_up_item_uuid']) and $dto['check_up_item_uuid'] != '') {
            $model->where('uuid', $dto['check_up_item_uuid']);
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }

            $data = $model->get();
        }

        $this->results['message'] = 'Check Up Item successfully fetched.';
        $this->results['data'] = $data;
    }
}
