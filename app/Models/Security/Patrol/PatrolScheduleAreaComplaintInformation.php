<?php

namespace App\Models\Security\Patrol;

use App\Models\BaseModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatrolScheduleAreaComplaintInformation extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'scr_ptr_patrol_schedule_area_complaint_informations';

    protected $hidden = [
        'id',
        'patrol_schedule_area_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
    ];

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function patrolScheduleArea () {
        return $this->belongsTo(PatrolScheduleArea::class, 'patrol_schedule_area_id');
    }

    public function patrolScheduleAreaComplaintImages () {
        return $this->hasMany(PatrolScheduleAreaComplaintImage::class, 'patrol_schedule_area_complaint_information_id');
    }
}
