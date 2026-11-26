<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpkeepReportCondition extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'hsk_upk_upkeep_report_conditions';
    public $timestamps = false;

    protected $fillable = [
        'upkeep_schedule_area_report_id',
        'condition',
        'is_checked',
        'index'
    ];

    protected $hidden = [
        'upkeep_schedule_area_report_id',
    ];

    public function upkeepScheduleAreaReport () {
        return $this->belongsTo(UpkeepScheduleAreaReport::class, 'upkeep_schedule_area_report_id');
    }
}
