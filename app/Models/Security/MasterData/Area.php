<?php

namespace App\Models\Security\MasterData;

use App\Models\AreaSecurityArea;
use App\Models\BaseModel;

class Area extends BaseModel
{
    protected $table = 'scr_md_areas';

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

    public function areaSecurityArea () {
        return $this->hasMany(AreaSecurityArea::class, 'security_area_id');
    }

    public function checkUpTemplates () {
        return $this->hasMany(CheckUpTemplate::class, 'area_id');
    }

    public function checkUpItems () {
        return $this->hasMany(CheckUpItem::class, 'area_id');
    }
}
