<?php
namespace App\Services\SiteService;

use App\Services\DefaultService;
use App\Services\ServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class GetTotalSecurityImageSizeService extends DefaultService implements ServiceInterface {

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
            join scr_ptr_patrol_schedule_area_report_images psari on psari.photo_id = fs.id
            join scr_ptr_patrol_schedule_area_reports psar on psari.patrol_schedule_area_report_id = psar.id
            join scr_ptr_patrol_schedule_areas psa on psar.patrol_schedule_area_id = psa.id
            join scr_ptr_patrol_schedules ps on psa.patrol_schedule_id = ps.id
            where ps.site_id = table1.id
            and ps.deleted_at is NULL
            and psar.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as patrol_report_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join scr_ptr_patrol_schedule_area_complaint_images psacig on psacig.photo_id = fs.id
            join scr_ptr_patrol_schedule_area_complaint_informations psaci on psacig.patrol_schedule_area_complaint_information_id = psaci.id
            join scr_ptr_patrol_schedule_areas psa on psaci.patrol_schedule_area_id = psa.id
            join scr_ptr_patrol_schedules ps on psa.patrol_schedule_id = ps.id
            where ps.site_id = table1.id
            and ps.deleted_at is NULL
            and psaci.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as patrol_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join scr_cmp_complaint_images ci on ci.photo_id = fs.id
            join scr_cmp_complaints c on ci.complaint_id = c.id
            join scr_md_area_locations al on c.area_location_id = al.id
            where al.site_id = table1.id
            and al.deleted_at is NULL
            and c.deleted_at is NULL
						and ci.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as security_complaint_image,
				(
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join scr_ir_incident_report_images iri on iri.photo_id = fs.id
            join scr_ir_incident_reports ir on iri.scr_incident_report_id = ir.id
            join scr_md_area_locations al on ir.scr_md_area_location_id = al.id
            where al.site_id = table1.id
            and ir.deleted_at is NULL
            and iri.deleted_at is NULL
						and al.deleted_at is NULL
            and fs.is_used is true
            and fs.deleted_at is null
        ) as security_incident_image,
        (
          SELECT COALESCE ( SUM ( fs.SIZE :: INTEGER ), 0 )
          FROM
              file_storages fs
              JOIN scr_gb_visitors v ON v.photo_in_id = fs.ID 
              JOIN scr_gb_visitor_cards vc on v.visitor_card_id = vc.id
              WHERE vc.site_id = table1.id
              AND fs.is_used IS TRUE 
              AND fs.deleted_at IS NULL 
        ) as visitor_in_size,
        (
          SELECT COALESCE ( SUM ( fs.SIZE :: INTEGER ), 0 )
          FROM
              file_storages fs
              JOIN scr_gb_visitors v ON v.photo_out_id = fs.ID 
              JOIN scr_gb_visitor_cards vc on v.visitor_card_id = vc.id
              WHERE vc.site_id = table1.id
              AND fs.is_used IS TRUE 
              AND fs.deleted_at IS NULL 
        ) as visitor_out_size
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return DB::select($query);
    }

}
