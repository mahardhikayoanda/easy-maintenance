<?php

namespace App\Models\Housekeeping\MasterData;

use App\Models\AreaHousekeepingArea;
use App\Models\BaseModel;

class Area extends BaseModel
{
    protected $table = 'hsk_md_areas';

    protected $hidden = [
        'id',
        'area_location_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function areaLocation()
    {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }

    public function areaHousekeepingArea () {
        return $this->hasMany(AreaHousekeepingArea::class, 'housekeeping_area_id');
    }

    public function checkUpTemplates () {
        return $this->hasMany(CheckUpTemplate::class, 'area_id');
    }
}
