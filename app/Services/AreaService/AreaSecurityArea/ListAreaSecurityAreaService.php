<?php
namespace App\Services\AreaService\AreaSecurityArea;

use App\Models\Area;
use App\Models\AreaSecurityArea;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class ListAreaSecurityAreaService extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;
        
        $model = AreaSecurityArea::with('area', 'securityArea')
        ->orderBy('area_id', 'ASC')
        ->orderBy('security_area_id', 'ASC');

        $model->whereHas('area', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['area_uuid'])) {
                $area_id = $this->findIdByUuid(Area::query(), $dto['area_uuid']);
                $q->where('id', $area_id);
            }
        });

        $model->whereHas('securityArea', function ($q) use ($dto) {
            $q->where('deleted_at',null);
            if (isset($dto['security_area_uuid'])) {
                $security_area_id = $this->findIdByUuid(SCRArea::query(), $dto['security_area_uuid']);
                $q->where('id', $security_area_id);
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

        $this->results['message'] = "Area Security Area successfully fetch";
        $this->results['data'] = $data;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
