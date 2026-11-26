<?php
namespace App\Services\SiteAssetFileService;

use App\Models\SiteAsset;
use App\Models\SiteAssetFile;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class GetSiteAssetFile extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);

        $dto['per_page'] = $dto['per_page'] ?? 10;
        $dto['page'] = $dto['page'] ?? 1;

        $model = SiteAssetFile::where('deleted_at',null)->with('siteAsset','file');

        if (isset($input_dto['search_param'])) {
            $model->where(function ($q) use ($input_dto) {
                $q->where('name','ILIKE','%'.$input_dto['search_param'].'%')
                ->orWhere('code','ILIKE','%'.$input_dto['search_param'].'%');
            });
        }

        if (isset($dto['site_asset_uuid'])) {
            $site_asset_id = $this->findIdByUuid(SiteAsset::query(), $dto['site_asset_uuid']);
            $model->where('site_asset_id',$site_asset_id);
        }

        if (isset($dto['site_asset_file_uuid']) and $dto['site_asset_file_uuid'] != '') {
            $model->where( 'uuid', $dto['site_asset_file_uuid'] );
            $data = $model->first();
        } else {
            if (isset($dto['with_pagination'])) {
                $this->results['pagination'] = $this->paginationDetail($dto['per_page'], $dto['page'], $model->count());
                $model = $this->paginateData($model, $dto['per_page'], $dto['page']);
            }
            $data = $model->get();
        }

        $this->results['message'] = "Site asset file successfully fetch";
        $this->results['data'] = $data;

    }

    public function prepare ($dto) {
        return $dto;
    }

    public function rules ($dto) {
        return [];
    }

}
