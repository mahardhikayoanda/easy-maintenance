<?php

namespace App\Models\Security\Patrol;

use App\Models\FileStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatrolScheduleAreaComplaintImage extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'scr_ptr_patrol_schedule_area_complaint_images';
    public $timestamps = false;

    protected $fillable = [
        'patrol_schedule_area_complaint_information_id',
        'photo_id'
    ];

    protected $hidden = [
        'patrol_schedule_area_complaint_information_id',
        'photo_id'
    ];

    public function patrolScheduleAreaComplaintInformation () {
        return $this->belongsTo(PatrolScheduleAreaComplaintInformation::class, 'patrol_schedule_area_complaint_information_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
