<?php

namespace App\Models;

use App\Enums\WeeklyRecurrenceType;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceTitle extends BaseModel
{
    use HasFactory;

    protected $table = 'maintenance_titles';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "maintenance_recurrence_type_id",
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
        "maintenance_recurrence_type_id",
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

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function manager () {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function maintenanceRecurrenceType() {
        return $this->belongsTo(MaintenanceRecurrenceType::class,'maintenance_recurrence_type_id');
    }

    public function maintenanceSchedules () {
        return $this->hasMany(MaintenanceSchedule::class, 'maintenance_title_id');
    }

    public function maintenanceScheduleExists () {
        return $this->hasMany(MaintenanceSchedule::class, 'maintenance_title_id')->where('deleted_at', null);
    }
}
