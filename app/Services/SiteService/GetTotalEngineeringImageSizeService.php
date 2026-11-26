<?php
namespace App\Services\SiteService;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GetTotalEngineeringImageSizeService extends DefaultService implements ServiceInterface {

    public function process ($dto) 
    {
        // if (!Cache::get("get_total_engineering_image_size")) {
            
        //     $data = $this->query();

        //     Cache::put("get_total_engineering_image_size", $data, now()->addHours(1));
        // } else {
        //     $data = Cache::get("get_total_engineering_image_size");
        // }

        $data = $this->query();

        $this->results['data'] = $data;
        $this->results['message'] = "total size successfully fetched";
    }

    private function query() 
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join maintenance_asset_report_images mari on mari.photo_id = fs.id
            join maintenance_asset_reports mar on mari.maintenance_asset_report_id = mar.id
            join maintenance_assets ma on mar.maintenance_asset_id = ma.id
            join maintenance_schedules ms on ma.maintenance_schedule_id = ms.id
            where ms.site_id = table1.id
            and ms.deleted_at is NULL
            and mari.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as maintenance_report_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join maintenance_asset_complaint_images macig on macig.photo_id = fs.id
            join maintenance_asset_complaint_informations maci on macig.maintenance_asset_complaint_information_id = maci.id
            join maintenance_assets ma on maci.maintenance_asset_id = ma.id
            join maintenance_schedules ms on ma.maintenance_schedule_id = ms.id
            where ms.site_id = table1.id
            and ms.deleted_at is NULL
            and macig.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as maintenance_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join complaint_images ci on ci.photo_id = fs.id
            join complaints c on ci.complaint_id = c.id
            join site_assets sa on c.site_asset_id = sa.id
            where sa.site_id = table1.id
            and sa.deleted_at is NULL
            and c.deleted_at is NULL
						and ci.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as engineering_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join incident_report_images iri on iri.photo_id = fs.id
            join incident_reports ir on iri.incident_report_id = ir.id
            join site_assets sa on ir.site_asset_id = sa.id
            where sa.site_id = table1.id
            and ir.deleted_at is NULL
            and iri.deleted_at is NULL
						and sa.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as engineering_incident_image
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return DB::select($query);
    }

}
