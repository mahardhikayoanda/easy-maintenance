<?php
namespace App\Services\FileStorageService;

use Illuminate\Support\Facades\DB;

class TotalImagesSizeFunctions 
{

    // MAINTENANCE / SECURITY / HOUSEKEEPING
    public static function maintenanceReportImageTotalSize()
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
        )
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function maintenanceComplaintImageTotalSize()
    {
        $query = "select 
        table1.name,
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
        )
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function patrolReportImageTotalSize()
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
        )
        from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function patrolComplaintImageTotalSize()
    {
        $query = "select 
        table1.name,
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function upkeepReportImageTotalSize()
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function upkeepComplaintImageTotalSize()
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    // COMPLAINT
    public static function engineeringComplaintImageTotalSize () 
    {
        $query = "select 
        table1.name,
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function securityComplaintImageTotalSize () 
    {
        $query = "select 
        table1.name,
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";
        
        return collect(DB::select($query));
    }

    public static function housekeepingComplaintImageTotalSize () 
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";
        
        return collect(DB::select($query));
    }

    // INCIDENT
    public static function engineeringIncidentImageTotalSize () 
    {
        $query = "select 
        table1.name,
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function securityIncidentImageTotalSize () 
    {
        $query = "select 
        table1.name,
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function housekeepingIncidentImageTotalSize () 
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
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
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }


    // GENERAL
    public static function siteImageSize () 
    {
        $query = "select 
        sites.name,
        COALESCE((fs.size::INTEGER / 1000),0) as value
        from sites
        join file_storages fs on sites.photo_id = fs.id
        where sites.deleted_at is NULL
        and fs.is_used is true
        and fs.deleted_at is null
        order by sites.name asc";

        return collect(DB::select($query));
    }

    public static function siteAssetImageSize () 
    {
        $query = "select 
        table1.name,
        (
            select 
            COALESCE(sum(fs.size::INTEGER),0) as value
            from file_storages fs
            join site_asset_images sai on sai.photo_id = fs.id
			join site_assets sa on sai.site_asset_id = sa.id
            where sa.site_id = table1.id
			and sai.deleted_at is null
			and sa.deleted_at is null
            and fs.is_used is true
			and fs.deleted_at is null
        ) from sites table1
        where table1.deleted_at is NULL
        order by table1.name asc";

        return collect(DB::select($query));
    }

    public static function visitorImageSize () 
    {
        $query = "SELECT
        table1.NAME,
        (
            SELECT COALESCE ( SUM ( fs.SIZE :: INTEGER ), 0 ) / 1000 
            FROM
                file_storages fs
                JOIN scr_gb_visitors v ON v.photo_in_id = fs.ID 
                JOIN scr_gb_visitor_cards vc on v.visitor_card_id = vc.id
                WHERE vc.site_id = table1.id
                AND fs.is_used IS TRUE 
                AND fs.deleted_at IS NULL 
        ) AS in_size,
        (
            SELECT COALESCE ( SUM ( fs.SIZE :: INTEGER ), 0 ) / 1000 
            FROM
                file_storages fs
                JOIN scr_gb_visitors v ON v.photo_out_id = fs.ID 
                JOIN scr_gb_visitor_cards vc on v.visitor_card_id = vc.id
                WHERE vc.site_id = table1.id
                AND fs.is_used IS TRUE 
                AND fs.deleted_at IS NULL 
        ) AS out_size
    FROM
        sites table1 
    WHERE
        table1.deleted_at IS NULL 
    ORDER BY
        table1.NAME ASC";

        return collect(DB::select($query));
    }
}
