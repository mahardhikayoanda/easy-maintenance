<?php
namespace App\Services\ReportService;

use App\Models\Site;
use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;

class GetTotalAset extends DefaultService implements ServiceInterface
{
    public function process($dto)
    {
        $dto = $this->prepare($dto);
        $query = "SELECT
        A.NAME,
        COUNT ( B.* )
        FROM
        asset_sub_categories
        A JOIN site_assets B ON A.id = B.asset_sub_category_id
        " . $dto['site_filter'] . "
        " . $dto['site_id_in_filter'] . "
        GROUP BY
        A.ID
        ORDER BY
        NAME ASC";
        $this->results['data'] = DB::select($query);
        $this->results['message'] = "Total aset successfully fetch";
    }

    public function prepare($dto)
    {
        $dto['site_filter'] = '';
        if (isset($dto['site_uuid'])) {
            $site_id = $this->findIdByUuid(Site::query(), $dto['site_uuid']);
            $dto['site_filter'] = ' and B.site_id = '. $site_id;
        }
        $dto['site_id_in_filter'] = '';
        if (isset($dto['site_id_in']) and !have_permission('site_akses_ke_semua_site')) {
            $str = implode(", ", $dto['site_id_in']);
            $dto['site_id_in_filter'] = ' and B.site_id in ('. $str.')';
        }
        return $dto;
    }
}

