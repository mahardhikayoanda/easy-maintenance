<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'complaints';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'manager_id',
        'area_id',
        'site_asset_id',
        'maintenance_schedule_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    protected $appends = [
        'status_name',
        'source_name'
    ];

    public function getStatusNameAttribute () {
        switch ($this->status) {
            case 1:
                return 'Pending';
                break;
            case 2:
                return 'Waiting Approval';
                break;
            case 3:
                return 'Accept';
                break;
            case 4:
                return 'Reject';
                break;
            default:
                return '-';
                break;
        }
    }

    public function getSourceNameAttribute() {
        switch ($this->source) {
            case 1:
                return 'Internal';
                break;
            case 2:
                return 'External';
                break;
            default:
                return '-';
                break;
        }
    }

    public function manager () {
        return $this->belongsTo(User::class,'manager_id');
    }

    public function maintenanceSchedule () {
        return $this->belongsTo(MaintenanceSchedule::class, 'maintenance_schedule_id');
    }

    public function area () {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function complaintImage () {
        return $this->hasMany(ComplaintImage::class, 'complaint_id');
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'complaint_images', 'complaint_id', 'photo_id');
    }

}
