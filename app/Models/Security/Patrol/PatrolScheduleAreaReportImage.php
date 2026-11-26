<?php

namespace App\Models\Security\Patrol;

use App\Models\FileStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolScheduleAreaReportImage extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'scr_ptr_patrol_schedule_area_report_images';
    public $timestamps = false;

    protected $fillable = [
        'patrol_schedule_area_report_id',
        'photo_id'
    ];

    protected $hidden = [
        'patrol_schedule_area_report_id',
        'photo_id'
    ];

    public function patrolScheduleArea () {
        return $this->belongsTo(PatrolScheduleArea::class, 'patrol_schedule_area_report_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
