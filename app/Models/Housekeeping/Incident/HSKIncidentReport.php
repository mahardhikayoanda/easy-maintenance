<?php

namespace App\Models\Housekeeping\Incident;

use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\User;

class HSKIncidentReport extends BaseModel
{
    protected $table = 'hsk_ir_incident_reports';
    
    protected $hidden = [
        'id',
        'housekeeper_id',
        'manager_id',
        'scr_md_area_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function housekeeper()
    {
        return $this->belongsTo(User::class, 'housekeeper_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'hsk_md_area_id');
    }

    public function areaLocation()
    {
        return $this->belongsTo(AreaLocation::class, 'hsk_md_area_location_id');
    }

    public function incidentReportImage()
    {
        return $this->hasMany(HSKIncidentReportImage::class, 'hsk_incident_report_id');
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'hsk_ir_incident_report_images', 'hsk_incident_report_id', 'photo_id');
    }
}
