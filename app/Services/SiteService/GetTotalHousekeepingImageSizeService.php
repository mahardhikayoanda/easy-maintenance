<?php
namespace App\Services\SiteService;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GetTotalHousekeepingImageSizeService extends DefaultService implements ServiceInterface {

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
            COALESCE(sum(fs.size::INTEGER),0)/1000 as value
            from file_storages fs
            join hsk_upk_upkeep_schedule_area_report_images usari on usari.photo_id = fs.id
            join hsk_upk_upkeep_schedule_area_reports usar on usari.upkeep_schedule_area_report_id = usar.id
            join hsk_upk_upkeep_schedule_areas usa on usar.upkeep_schedule_area_id = usa.id
            join hsk_upk_upkeep_schedules us on usa.upkeep_schedule_id = us.id
            where us.site_id = table1.id
            and us.deleted_at is NULL
            and usar.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as upkeep_report_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0)/1000 as value
            from file_storages fs
            join hsk_upk_upkeep_schedule_area_complaint_images usacig on usacig.photo_id = fs.id
            join hsk_upk_upkeep_schedule_area_complaint_informations usaci on usacig.upkeep_schedule_area_complaint_information_id = usaci.id
            join hsk_upk_upkeep_schedule_areas usa on usaci.upkeep_schedule_area_id = usa.id
            join hsk_upk_upkeep_schedules us on usa.upkeep_schedule_id = us.id
            where us.site_id = table1.id
            and us.deleted_at is NULL
            and usaci.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as upkeep_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0)/1000 as value
            from file_storages fs
            join hsk_cmp_complaint_images ci on ci.photo_id = fs.id
            join hsk_cmp_complaints c on ci.complaint_id = c.id
            join hsk_md_area_locations al on c.area_location_id = al.id
            where al.site_id = table1.id
            and al.deleted_at is NULL
            and c.deleted_at is NULL
						and ci.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as housekeeping_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0)/1000 as value
            from file_storages fs
            join hsk_ir_incident_report_images iri on iri.photo_id = fs.id
            join hsk_ir_incident_reports ir on iri.hsk_incident_report_id = ir.id
            join hsk_md_area_locations al on ir.hsk_md_area_location_id = al.id
            where al.site_id = table1.id
            and ir.deleted_at is NULL
            and iri.deleted_at is NULL
						and al.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as housekeeping_incident_image
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return DB::select($query);
    }

}
