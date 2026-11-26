<?php
namespace App\Services\AreaService;

use App\Models\Area;
use App\Models\FileStorage;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreArea extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $area = new Area;

        $area->site_id = $dto['site_id'];
        $area->name = $dto['name'];
        $area->code = $dto['code'] ?? null;
        $area->detail_location = $dto['detail_location'] ?? null;

        $this->prepareAuditActive($area);
        $this->prepareAuditInsert($area);

        $area->save();

        $this->results['message'] = "Asset Brand successfully stored";
        $this->results['data'] = $area;
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
            'name' => ['required', 'string', new UniqueData(new Area, 'name')],
            'code' => ['required', 'string', new UniqueData(new Area, 'code')],
            'detail_location' => ['required']
        ];
    }

}
