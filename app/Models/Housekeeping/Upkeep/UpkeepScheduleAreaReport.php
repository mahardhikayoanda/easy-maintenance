<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use App\Models\Housekeeping\MasterData\CheckUpItem;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepScheduleAreaReport extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'hsk_upk_upkeep_schedule_area_reports';

    protected $hidden = [
        'id',
        'upkeep_schedule_area_id',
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

    public function upkeepScheduleArea () {
        return $this->belongsTo(UpkeepScheduleArea::class, 'upkeep_schedule_area_id');
    }

    public function checkUpItem () {
        return $this->belongsTo(CheckUpItem::class, 'check_up_item_id');
    }

    public function upkeepReportConditions () {
        return $this->hasMany(UpkeepReportCondition::class, 'upkeep_schedule_area_report_id')->orderBy('index', 'asc');
    }

    public function filledUpkeepReportCondition () {
        return $this->hasOne(UpkeepReportCondition::class, 'upkeep_schedule_area_report_id')->where('is_checked', true);
    }

    public function upkeepScheduleAreaReportImages () {
        return $this->hasMany(UpkeepScheduleAreaReportImage::class, 'upkeep_schedule_area_report_id');
    }
}
