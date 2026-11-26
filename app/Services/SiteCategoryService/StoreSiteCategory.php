<?php
namespace App\Services\SiteCategoryService;

use App\Models\SiteCategory;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSiteCategory extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_category = new SiteCategory;

        $site_category->name = $dto['name'];
        $site_category->code = $dto['code'];
        $site_category->description = $dto['description'];

        $this->prepareAuditActive($site_category);
        $this->prepareAuditInsert($site_category);
        $site_category->save();

        $this->results['message'] = "Site category successfully stored";
        $this->results['data'] = $site_category;
    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [
            'name' => ['required', 'string', new UniqueData(new SiteCategory, 'name')],
            'code' => ['required', 'string', new UniqueData(new SiteCategory, 'code')],
        ];
    }

}
