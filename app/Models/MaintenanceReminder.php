<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceReminder extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_reminders';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_asset_id',
        'reminder_type_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function createdBy () {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function reminderType () {
        return $this->belongsTo(ReminderType::class, 'reminder_type_id');
    }
}
