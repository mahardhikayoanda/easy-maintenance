<?php

namespace App\Models\Housekeeping\MasterData;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AreaLocationHousekeeping extends Model
{
    protected $table = 'hsk_md_area_location_housekeepings';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'housekeeping_id',
        'area_location_id',
    ];

    protected $hidden = [
        'housekeeping_id',
        'area_location_id',
    ];

    public function housekeeping()
    {
        return $this->belongsTo(User::class, 'housekeeping_id');
    }

    public function areaLocation()
    {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }
}
