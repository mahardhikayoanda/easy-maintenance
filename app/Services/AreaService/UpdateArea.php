<?php
namespace App\Services\AreaService;

use App\Models\Area;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateArea extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $area = Area::find($dto['area_id']);

        $area->site_id = $dto['site_id'] ?? $area->site_id;
        $area->name = $dto['name'] ?? $area->name;
        $area->code = $dto['code'] ?? $area->code;
        $area->detail_location = $dto['detail_location'] ?? $area->detail_location;

        $this->prepareAuditUpdate($area);

        $area->save();

        $this->results['message'] = "Asset Brand successfully updated";
        $this->results['data'] = $area;
    }

    public function prepare ($dto) {

        $dto['area_id'] = $this->findIdByUuid(Area::query(), $dto['area_uuid']);

        if (isset($dto['site_uuid']))
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'area_uuid' => ['required', 'uuid', new ExistsUuid('areas')],
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
            'name' => ['nullable', new UniqueData('areas','code',$dto['site_uuid'])],
            'code' => ['nullable', new UniqueData('areas','code',$dto['site_uuid'])],
        ];
    }

}
