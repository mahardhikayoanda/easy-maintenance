<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Enums\WeeklyRecurrenceType;
use App\Models\BaseModel;
use App\Models\Housekeeping\Upkeep\UpkeepRecurrenceType;
use App\Models\Site;
use App\Models\User;

class UpkeepTitle extends BaseModel
{
    protected $table = 'hsk_upk_upkeep_titles';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "upkeep_recurrence_type_id",
        "site_name",
        "site_address",
        "datetime",
        "title",
        "description",
        "weekly_recurrence_type",
        "is_active",
        "version",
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
        "upkeep_recurrence_type_id",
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

    public function upkeepRecurrenceType()
    {
        return $this->belongsTo(UpkeepRecurrenceType::class, 'upkeep_recurrence_type');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function upkeepSchedules()
    {
        return $this->hasMany(UpkeepSchedule::class, 'upkeep_title_id');
    }

    public function upkeepScheduleExists()
    {
        return $this->hasMany(UpkeepSchedule::class, 'upkeep_title_id')->where('deleted_at', null);
    }
}
