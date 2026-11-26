<?php
namespace App\Services\HandlingTypeTemplateService;

use App\Exceptions\CustomException;
use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\HandlingTypeTemplate;
use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreHandlingTypeTemplate extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $handling_type_template = new HandlingTypeTemplate;

        $handling_type_template->site_id = $dto['site_id'];
        $handling_type_template->asset_category_id = $dto['asset_category_id'];
        $handling_type_template->asset_sub_category_id = $dto['asset_sub_category_id'];
        $handling_type_template->name = $dto['name'];
        $handling_type_template->code = $dto['code'] ?? null;
        $handling_type_template->description = $dto['description'] ?? null;

        $this->prepareAuditActive($handling_type_template);
        $this->prepareAuditInsert($handling_type_template);
        $handling_type_template->save();

        $this->results['message'] = "Handling type template successfully stored";
        $this->results['data'] = $handling_type_template;
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);

        $check_handling_type_template = HandlingTypeTemplate::where('deleted_at',null)
        ->where('site_id', $dto['site_id'])
        ->where('asset_category_id', $dto['asset_category_id'])
        ->where('asset_sub_category_id', $dto['asset_sub_category_id'])
        ->first();

        if ($check_handling_type_template != null) {
            $site = Site::find($dto['site_id']);
            $asset_category = AssetCategory::find($dto['asset_category_id']);
            $asset_sub_category = AssetSubCategory::find($dto['asset_sub_category_id']);
            throw new CustomException("Template pengecekan dengan kategori ". $asset_category->name.
            ", sub kategori ". $asset_sub_category->name .
            " untuk site ". $site->name . " sudah terdaftar");
        }

       return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['uuid','required', new ExistsUuid('sites')],
            'asset_category_uuid' => ['uuid','required', new ExistsUuid('asset_categories')],
            'asset_sub_category_uuid' => ['uuid','required', new ExistsUuid('asset_sub_categories')],
            'name' => [ 'required', new UniqueData('handling_type_templates','name') ],
            'code' => [ 'required', new UniqueData('handling_type_templates','code') ],
            'description' => 'nullable',
        ];
    }

}
