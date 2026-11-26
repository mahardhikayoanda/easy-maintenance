<?php
namespace App\Services\SiteAssetFileService;

use App\Models\FileStorage;
use App\Models\SiteAsset;
use App\Models\SiteAssetFile;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSiteAssetFile extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset_file = SiteAssetFile::find($dto['site_asset_file_id']);

        if (isset($dto['file_id'])) {
            if ($site_asset_file->file_id != null) {
                FileStorage::find($site_asset_file->file_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['file_id'])->update(['is_used'=>true]);
        }

        $site_asset_file->site_asset_id = $dto['site_asset_id'] ?? $site_asset_file->site_asset_id;
        $site_asset_file->file_id = $dto['file_id'] ?? $site_asset_file->file_id;
        $site_asset_file->name = $dto['name'] ?? $site_asset_file->name;
        $site_asset_file->code = $dto['code'] ?? $site_asset_file->code;
        $site_asset_file->address = $dto['address'] ?? $site_asset_file->address;

        $this->prepareAuditUpdate($site_asset_file);

        $this->results['message'] = "Site asset file successfully updated";
        $this->results['data'] = $site_asset_file;
    }

    public function prepare ($dto) {
        $dto['site_asset_file_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_file_uuid']);
        $dto['site_asset_id'] = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
        $dto['file_id'] = $this->findIdByUuid(FileStorage::query(), $dto['file_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_file_uuid' => ['required', 'uuid', new ExistsUuid('site_asset_files')],
            'site_asset_uuid' => ['requried','uuid', new ExistsUuid('site_assets')],
            'file_uuid' => ['requried','uuid', new ExistsUuid('file_storages')],
            'name' => ['nullable'],
            'code' => ['nullable'],
            'address' => ['nullable'],
        ];
    }

}
