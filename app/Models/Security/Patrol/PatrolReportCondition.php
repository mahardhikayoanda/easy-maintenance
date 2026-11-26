<?php

namespace App\Models\Security\Patrol;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolReportCondition extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'scr_ptr_patrol_report_conditions';
    public $timestamps = false;

    protected $fillable = [
        'patrol_schedule_area_report_id',
        'condition',
        'is_checked',
        'index'
    ];

    protected $hidden = [
        'patrol_schedule_area_report_id',
    ];

    public function patrolScheduleAreaReport () {
        return $this->belongsTo(PatrolScheduleAreaReport::class, 'patrol_schedule_area_report_id');
    }
}
