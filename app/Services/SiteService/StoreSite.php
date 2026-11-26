<?php
namespace App\Services\SiteService;

use App\Models\FileStorage;
use App\Models\Site;
use App\Models\SiteCategory;
use App\Rules\ExistsUuid;
use App\Rules\UniqueData;
use App\Services\DefaultService;
use App\Services\ServiceInterface;

class StoreSite extends DefaultService implements ServiceInterface {

    public function process ($dto) {

        $dto = $this->prepare($dto);
        $site = new Site;

        if (isset($dto['photo_id'])) {
            FileStorage::find($dto['photo_id'])->update(['is_used'=>true]);
        }

        $site->site_category_id = $dto['site_category_id'];
        $site->photo_id = $dto['photo_id'];
        $site->name = $dto['name'];
        $site->code = $dto['code'];
        $site->address = $dto['address'];
        $site->description = $dto['description'];
        $site->is_report_nullable = $dto['is_report_nullable'];
        $site->is_auto_approve = $dto['is_auto_approve'] ?? 0;

        $this->prepareAuditActive($site);
        $this->prepareAuditInsert($site);

        $site->save();

        $this->results['message'] = "Site successfully stored";
        $this->results['data'] = $site;

    }

    public function prepare ($dto) {
        $dto['site_category_id'] = $this->findIdByUuid( SiteCategory::query(), $dto['site_category_uuid'] );
        if (isset($dto['photo_uuid'])) {
            $dto['photo_id'] = $this->findIdByUuid( FileStorage::query(), $dto['photo_uuid'] );
        }

        return $dto;
    }

    public function rules ($dto) {
        return [
            'site_category_uuid' => [ 'required', 'uuid', new ExistsUuid('site_categories') ],
            'photo_uuid' => [ 'required', 'uuid', new ExistsUuid('file_storages') ],
            'name' => ['required', 'string', new UniqueData(new Site, 'name')],
            'code' => ['required', 'string', new UniqueData(new Site, 'code')],
            'address' => ['required','min:5'],
            'description' => ['nullable'],
        ];
    }

}
