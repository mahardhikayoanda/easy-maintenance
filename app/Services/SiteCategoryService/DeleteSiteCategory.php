<?php
namespace App\Services\SiteCategoryService;

use App\Models\SiteCategory;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSiteCategory extends DefaultService implements ServiceInterface {


    public function process ($dto) {

        $dto = $this->prepare($dto);

        $site_asset = SiteCategory::find($dto['site_category_id']);

        $this->results['message'] = "Site category successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site_asset, $dto);

    }

    public function prepare ($dto) {
        $dto['site_category_id'] = $this->findIdByUuid(SiteCategory::query(), $dto['site_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_category_uuid' => ['required', 'uuid', new ExistsUuid('site_categories')]
        ];
    }

}
