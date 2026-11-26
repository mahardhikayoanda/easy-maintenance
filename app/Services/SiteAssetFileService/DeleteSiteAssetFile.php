<?php
namespace App\Services\SiteAssetFileService;

use App\Models\FileStorage;
use App\Models\SiteAssetFile;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class DeleteSiteAssetFile extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);

        $site_asset_file = SiteAssetFile::find($dto['site_asset_file_id']);
        FileStorage::find($site_asset_file->file_id)->update([
            'is_used' => false
        ]);
        $this->results['message'] = "Maintenance asset handling type successfully deleted";
        $this->results['data'] = $this->activeAndRemoveData($site_asset_file, $dto);
    }

    public function prepare ($dto) {
        $dto['site_asset_file_id'] = $this->findIdByUuid(SiteAssetFile::query(), $dto['site_asset_file_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_asset_file_uuid' => ['required', 'uuid', new ExistsUuid('site_asset_files')]
        ];
    }

}
