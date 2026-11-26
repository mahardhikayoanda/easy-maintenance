<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HousekeepingUpkeepSchedule extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'hsk_upk_housekeeping_upkeep_schedules';
    public $timestamps = false;

    protected $fillable = [
        'upkeep_schedule_id',
        'housekeeping_id'
    ];

    protected $hidden = [
        'upkeep_schedule_id',
        'housekeeping_id',
    ];

    public function upkeepSchedule () {
        return $this->belongsTo(UpkeepSchedule::class, 'upkeep_schedule_id');
    }

    public function housekeeping () {
        return $this->belongsTo(User::class, 'housekeeping_id');
    }
}
