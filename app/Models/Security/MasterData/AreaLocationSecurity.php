<?php

namespace App\Models\Security\MasterData;

use App\Models\Security\MasterData\Area;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AreaLocationSecurity extends Model
{
    protected $table = 'scr_md_area_location_securities';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'security_id',
        'area_location_id',
    ];

    protected $hidden = [
        // 'security_id',
        // 'area_location_id',
    ];

    public function security()
    {
        return $this->belongsTo(User::class, 'security_id');
    }

    public function areaLocation()
    {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }
}
