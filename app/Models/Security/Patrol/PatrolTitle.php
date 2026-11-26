<?php

namespace App\Models\Security\Patrol;

use App\Enums\WeeklyRecurrenceType;
use App\Models\BaseModel;
use App\Models\Site;
use App\Models\User;

class PatrolTitle extends BaseModel
{
    protected $table = 'scr_ptr_patrol_titles';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "patrol_recurrence_type_id",
        "site_name",
        "site_address",
        "datetime",
        "title",
        "description",
        "weekly_recurrence_type",
        "is_active",
        "created_by",
        "updated_by",
        "deleted_by",
        "created_at",
        "updated_at",
        "deleted_at",
    ];

    protected $hidden = [
        'id',
        'site_id',
        'manager_id',
        "patrol_recurrence_type_id",
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    protected $casts = [
        'weekly_recurrence_type' => WeeklyRecurrenceType::class
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function patrolRecurrenceType()
    {
        return $this->belongsTo(PatrolRecurrenceType::class, 'patrol_recurrence_type');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function patrolSchedules () {
        return $this->hasMany(PatrolSchedule::class, 'patrol_title_id');
    }

    public function patrolScheduleExists () {
        return $this->hasMany(PatrolSchedule::class, 'patrol_title_id')->where('deleted_at', null);
    }
}
