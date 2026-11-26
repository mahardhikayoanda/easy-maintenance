<?php

namespace App\Models\Housekeeping\MasterData;

use App\Models\BaseModel;
use App\Models\Site;

class AreaLocation extends BaseModel
{
    protected $table = 'hsk_md_area_locations';

    protected $hidden = [
        'id',
        'site_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    public function areas()
    {
        return $this->hasMany(Area::class, 'area_location_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
