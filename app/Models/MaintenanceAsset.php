<?php

namespace App\Models;

use App\Models\User as Technician;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceAsset extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_assets';

    protected $fillable = [
        'maintenance_asset_status_id'
    ];

    protected $casts = [
        // 'start_at'  => 'date:d/m/Y - H:i',
        // 'finish_at'  => 'date:d/m/Y - H:i',
    ];

    protected $hidden = [
        'id',
        'maintenance_schedule_id',
        'technician_id',
        'maintenance_asset_status_id',
        'asset_location',
        'site_asset_id',
        'is_verified',
        'approved_by',
        'rejected_by',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function maintenanceSchedule () {
        return $this->belongsTo(MaintenanceSchedule::class, 'maintenance_schedule_id');
    }

    public function technician () {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    public function maintenanceAssetStatus () {
        return $this->belongsTo(MaintenanceAssetStatus::class, 'maintenance_asset_status_id');
    }

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function maintenanceAssetReport () {
        return $this->hasMany(MaintenanceAssetReport::class, 'maintenance_asset_id')
        ->where('deleted_at',null)
        ->orderBy('row_index','asc');
    }

    public function maintenanceAssetComplaintInformation () {
        return $this->hasOne(MaintenanceAssetComplaintInformation::class, 'maintenance_asset_id');
    }

    public function approvedBy () {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy () {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    public function technicianOnAssetMaintenance () {
        return $this->hasMany(TechnicianOnAssetMaintenance::class, 'maintenance_asset_id');
    }

}
