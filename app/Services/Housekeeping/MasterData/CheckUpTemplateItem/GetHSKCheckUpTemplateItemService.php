<?php

namespace App\Services\Housekeeping\MasterData\CheckUpTemplateItem;

use App\Models\Housekeeping\MasterData\CheckUpTemplateItem;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetHSKCheckUpTemplateItemService extends DefaultService implements ServiceInterface {

    public function process($dto)
    {
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = CheckUpTemplateItem::query();

        if (isset($dto['with'])) {
            $model->with($dto['with']);
        }

        // if (isset($dto['search_param']) and $dto['search_param'] != null) {
        //     $model->where('condition','ILIKE','%'.$dto['search_param'].'%');
        // }
        
        if (isset($dto['with_pagination'])) {
            $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
            $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
        }

        $data = $model->get();

        $this->results['message'] = 'Check Up Template Item successfully fetched.';
        $this->results['data'] = $data;
    }
}
