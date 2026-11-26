<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HousekeepingOnAreaUpkeep extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'hsk_upk_housekeeping_on_area_upkeeps';
    public $timestamps = false;

    protected $fillable = [
        'upkeep_schedule_area_id',
        'housekeeping_id'
    ];

    protected $hidden = [
        'upkeep_schedule_area_id',
        'housekeeping_id'
    ];

    public function upkeepScheduleArea () {
        return $this->belongsTo(UpkeepScheduleArea::class, 'upkeep_schedule_area_id');
    }

    public function housekeeping () {
        return $this->belongsTo(User::class, 'housekeeping_id');
    }
}
