<?php
namespace App\Services\SiteAssetService;

use App\Exceptions\CustomException;
use App\Helpers\Generate;
use App\Models\AssetBrand;
use App\Models\AssetCategory;
use App\Models\AssetSubCategory;
use App\Models\HandlingTypeTemplate;
use App\Models\Site;
use App\Models\SiteAsset;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Str;

class StoreSiteAsset extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset = new SiteAsset;

        $site_asset->site_id = $dto['site_id'];
        $site_asset->asset_brand_id = $dto['asset_brand_id'];
        $site_asset->asset_category_id = $dto['asset_category_id'];
        $site_asset->asset_sub_category_id = $dto['asset_sub_category_id'];
        $site_asset->handling_type_template_id = $dto['handling_type_template_id'];
        $site_asset->asset_type = $dto['asset_type'];
        $site_asset->name = $dto['name'];
        $site_asset->qr_string = $dto['qr_string'];
        $site_asset->code = $dto['code'] ?? null;
        $site_asset->description = $dto['description']?? null;
        $site_asset->serial_number = $dto['serial_number']?? null;
        $site_asset->capacity = $dto['capacity']?? null;
        $site_asset->asset_location = $dto['asset_location'];

        $this->prepareAuditActive($site_asset);
        $this->prepareAuditInsert($site_asset);
        $site_asset->save();

        $this->results['message'] = "Site asset successfully stored";
        $this->results['data'] = $site_asset;
    }

    public function prepare ($dto) {
        $site = app('GetSite')->execute([
            'site_uuid' => $dto['site_uuid']
        ]);
        $dto['site_id'] = $site['data']->id;
        $dto['asset_brand_id'] = $this->findIdByUuid(AssetBrand::query(), $dto['asset_brand_uuid']);
        $dto['asset_category_id'] = $this->findIdByUuid(AssetCategory::query(), $dto['asset_category_uuid']);
        $dto['asset_sub_category_id'] = $this->findIdByUuid(AssetSubCategory::query(), $dto['asset_sub_category_uuid']);
        $dto['qr_string'] = Generate::generateRandomStringAndNumber(200);

        if (isset($dto['handling_type_template_uuid'])) {
            if (Str::isUuid($dto['handling_type_template_uuid'])) {
                $dto['handling_type_template_id'] = $this->findIdByUuid(HandlingTypeTemplate::query(), $dto['handling_type_template_uuid']);
                if ($dto['handling_type_template_id'] == null) {
                    throw new CustomException('Template not found',403);
                }
            } else {
                $dto['handling_type_template_id'] = $dto['handling_type_template_uuid'];
            }
        }

        $check_asset_name = SiteAsset::where('site_id', $dto['site_id'])->where('name',$dto['name'])->where('deleted_at',null)->first();
        if ($check_asset_name != null) {
            throw new CustomException('Nama asset '. $dto['name'] . ' sudah digunakan di site '. $site['data']->name,400);
        }
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => ['required', 'uuid', new ExistsUuid('sites')],
            'asset_brand_uuid' => ['required', 'uuid', new ExistsUuid('asset_brands')],
            'asset_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_categories')],
            'asset_sub_category_uuid' => ['required', 'uuid', new ExistsUuid('asset_sub_categories')],
            'handling_type_template_uuid' => ['required'],
            'asset_type' => ['required'],
            'name' => ['required'],
            'code' => ['nullable'],
            'description' => ['nullable'],
            'asset_location' => ['nullable'],
            'serial_number' => ['nullable'],
            'capacity' => ['nullable'],
        ];
    }

    public function messages ($dto)  {
        return [
            'site_uuid.required' => "Site required",
            'asset_brand_uuid.required' => "Merk aset required",
            'asset_category_uuid.required' => "Kategori aset required",
            "asset_type.required" => "Tipe aset required",
            "handling_type_template_uuid.required" => "Template pengecekan aset required",
            "name.required" => "Nama aset required",
        ];
    }

}
