<?php
namespace App\Services\SiteService;

use App\Models\Site;
use App\Rules\ExistsUuid;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetSiteAssetCategoryCounter extends DefaultService implements ServiceInterface {

    public function process ($dto) {
        $dto = $this->prepare($dto);
        $this->results['data'] = [
            "asset_category" => DB::select($this->queryCategory(),[$dto['site_id']]),
        "asset_sub_category" => DB::select($this->querySubCategory(),[$dto['site_id']])
        ];
        $this->results['message'] = "Site maintenance status counter successfully fetched";
    }

    private function queryCategory () {
        return "SELECT
            ac.name,
            count(*)
        FROM
            site_assets sa
            JOIN asset_categories ac on sa.asset_category_id = ac.id
        WHERE
            site_id = ?
            AND sa.deleted_at is null
            AND ac.deleted_at is null
        GROUP BY
            ac.name";
    }

    private function querySubCategory () {
        return "SELECT
            ac.name,
            count(*)
        FROM
            site_assets sa
            JOIN asset_sub_categories ac on sa.asset_sub_category_id = ac.id
        WHERE
            site_id = ?
            AND sa.deleted_at is null
            AND ac.deleted_at is null
        GROUP BY
            ac.name";
    }

    public function prepare ($dto) {
        $dto['site_id'] = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
        return $dto;
    }

    public function rules ($dto) {
        return [
            "site_uuid" => ['required', 'uuid', new ExistsUuid('sites')],
        ];
    }
}
