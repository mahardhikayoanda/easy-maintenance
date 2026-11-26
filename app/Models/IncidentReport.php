<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReport extends Model
{
    use HasFactory;
    protected $table = 'incident_reports';
    public $timestamps = false;

    protected $fillable = [
    ];

    protected $hidden = [
        'id',
        'technician_id',
        'manager_id',
        'site_asset_id',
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
    ];

    public function technician () {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function manager () {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function incidentReportImage () {
        return $this->hasMany(IncidentReportImage::class, 'incident_report_id');
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'incident_report_images', 'incident_report_id', 'photo_id');
    }
}
