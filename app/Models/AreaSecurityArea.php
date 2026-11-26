<?php

namespace App\Models;

use App\Models\Area;
use App\Models\Security\MasterData\Area as SCRArea;
use Illuminate\Database\Eloquent\Model;

class AreaSecurityArea extends Model
{
    protected $table = 'scr_md_area_security_areas';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'area_id',
        'security_area_id'
    ];

    protected $hidden = [
        'area_id',
        'security_area_id'
    ];

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function securityArea()
    {
        return $this->belongsTo(SCRArea::class, 'security_area_id');
    }
}
