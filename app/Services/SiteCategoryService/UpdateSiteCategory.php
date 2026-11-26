<?php
namespace App\Services\SiteCategoryService;

use App\Models\SiteCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSiteCategory extends DefaultService implements ServiceInterface {


    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_category = SiteCategory::find($dto['site_category_id']);

        $site_category->name = $dto['name'] ?? $site_category->name;
        $site_category->code = $dto['code'] ?? $site_category->code;
        $site_category->description = $dto['description'] ?? $site_category->description;

        $this->prepareAuditUpdate($site_category);
        $site_category->save();

        $this->results['message'] = "Site category successfully updated";
        $this->results['data'] = $site_category;
    }

    public function prepare ($dto) {
        $dto['site_category_id'] = $this->findIdByUuid(SiteCategory::query(), $dto['site_category_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_category_uuid' => ['required', 'uuid', new ExistsUuid('site_categories') ],
            'name' => ['required', new UniqueData(new SiteCategory,'name', $dto['site_category_uuid'])],
            'code' => ['required', new UniqueData(new SiteCategory,'code', $dto['site_category_uuid'])],
            'description' => ['nullable'],
        ];
    }

}
