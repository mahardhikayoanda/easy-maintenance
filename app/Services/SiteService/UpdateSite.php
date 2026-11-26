<?php
namespace App\Services\SiteService;

use App\Models\FileStorage;
use App\Models\Site;
use App\Models\SiteCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class UpdateSite extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);
        $site = Site::find( $dto['site_id'] );

        if (isset($dto['photo_id'])) {
            if ($site->photo_id != null) {
                FileStorage::find($site->photo_id)->update(['is_used'=>false]);
            }
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $site->site_category_id = $dto['site_category_id'] ?? $site->site_category_id ;
        $site->photo_id = $dto['photo_id'] ?? $site->photo_id ;
        $site->name = $dto['name'] ?? $site->name ;
        $site->code = $dto['code'] ?? $site->code ;
        $site->address = $dto['address'] ?? $site->address ;
        $site->description = $dto['description'] ?? $site->description ;
        $site->is_report_nullable = $dto['is_report_nullable'] ?? $site->is_report_nullable;
        $site->is_auto_approve = $dto['is_auto_approve'] ?? $site->is_auto_approve;

        $this->prepareAuditUpdate($site);

        $site->save();

        $this->results['message'] = "Site successfully updated";
        $this->results['data'] = $site;

    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid( Site::query() , $dto['site_uuid']);
        $dto['site_category_id'] = $this->findIdByUuid( SiteCategory::query(), $dto['site_category_uuid'] );
        $dto['photo_id'] = $this->findIdByUuid( FileStorage::query(), $dto['photo_uuid'] );

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_uuid' => [ 'required', 'uuid', new ExistsUuid('sites') ],
            'site_category_uuid' => [ 'required', 'uuid', new ExistsUuid('site_categories') ],
            'photo_uuid' => [ 'nullable', 'uuid', new ExistsUuid('file_storages') ],
            'name' => ['nullable', new UniqueData('sites','name',$dto['site_uuid'])],
            'code' => ['nullable', new UniqueData('sites','code',$dto['site_uuid'])],
            'address' => ['required','min:5'],
            'description' => ['nullable'],
        ];
    }

}
