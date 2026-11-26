<?php

namespace App\Models;

use App\Models\Area;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use Illuminate\Database\Eloquent\Model;

class AreaHousekeepingArea extends Model
{
    protected $table = 'hsk_md_area_housekeeping_areas';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'area_id',
        'housekeeping_area_id'
    ];

    protected $hidden = [
        'area_id',
        'housekeeping_area_id'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function housekeepingArea()
    {
        return $this->belongsTo(HSKArea::class, 'housekeeping_area_id');
    }   
}
