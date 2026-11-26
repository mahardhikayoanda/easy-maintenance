<?php

namespace App\Models\Security\Patrol;

use App\Models\BaseModel;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatrolScheduleArea extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'scr_ptr_patrol_schedule_areas';

    protected $hidden = [
        'id',
        'patrol_schedule_id',
        'area_id',
        'area_location_id',
        'security_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
    ];

    protected $appends = [
        'patrol_schedule_area_status_detail',
        'patrol_schedule_area_status',
    ];

    public function getPatrolScheduleAreaStatusAttribute()
    {
        switch ($this->status) {
            case 1: {
                return 'Baru';
            }
            case 2 : {
                return 'Berjalan';
            }
            case 3 : {
                return 'Approval';
            }
            case 4 : {
                return 'Tunda';
            }
            case 5 : {
                return 'Selesai';
            }
            case 6 : {
                return 'Reject';
            }
        }
    }

    public function getPatrolScheduleAreaStatusDetailAttribute()
    {
        return [
            'label' => $this->getPatrolScheduleAreaStatusAttribute() ?? null,
            'value' => $this->status ?? null
        ];
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function security() {
        return $this->belongsTo(User::class,'security_id');
    }

    public function patrolSchedule () {
        return $this->belongsTo(PatrolSchedule::class, 'patrol_schedule_id');
    }

    public function area () {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function areaLocation () {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }

    public function securityOnAreaPatrol () {
        return $this->hasMany(SecurityOnAreaPatrol::class, 'patrol_schedule_area_id');
    }

    public function patrolScheduleAreaReports () {
        return $this->hasMany(PatrolScheduleAreaReport::class, 'patrol_schedule_area_id')->where('deleted_at', null)->orderBy('id', 'asc');
    }

    public function patrolScheduleAreaComplaintInformation () {
        return $this->hasMany(PatrolScheduleAreaComplaintInformation::class, 'patrol_schedule_area_id')->where('deleted_at', null)->orderBy('id', 'asc');
    }

    public function approvedBy () {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy () {
        return $this->belongsTo(User::class, 'rejected_by');
    }
}
