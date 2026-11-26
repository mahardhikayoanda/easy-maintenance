<?php
namespace App\Services\SiteService;

use App\Models\FileStorage;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSite extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $site = Site::find($dto['site_id']);


        if (isset($site->photo_id))
        FileStorage::find($site->photo_id)->update([
            'is_used' => false
        ]);

        $this->results['message'] = "Asset Brand successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site, $dto);
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')]
        ];
    }

}
