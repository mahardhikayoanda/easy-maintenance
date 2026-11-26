<?php

namespace App\Models\Security\Patrol;

use App\Models\BaseModel;
use App\Models\Security\MasterData\CheckUpItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatrolScheduleAreaReport extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'scr_ptr_patrol_schedule_area_reports';

    protected $hidden = [
        'id',
        'patrol_schedule_area_id',
        'check_up_item_id',
        'area_location_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
    ];

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function patrolScheduleArea () {
        return $this->belongsTo(PatrolScheduleArea::class, 'patrol_schedule_area_id');
    }

    public function checkUpItem () {
        return $this->belongsTo(CheckUpItem::class, 'check_up_item_id');
    }

    public function patrolReportConditions () {
        return $this->hasMany(PatrolReportCondition::class, 'patrol_schedule_area_report_id')->orderBy('index', 'asc');
    }

    public function filledPatrolReportCondition () {
        return $this->hasOne(PatrolReportCondition::class, 'patrol_schedule_area_report_id')->where('is_checked', true);
    }

    public function patrolScheduleAreaReportImages () {
        return $this->hasMany(PatrolScheduleAreaReportImage::class, 'patrol_schedule_area_report_id');
    }
}
