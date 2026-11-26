<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAssetReport extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_asset_reports';
    protected $fillable = [];
    protected $hidden = [
        'id',
        'maintenance_asset_id',
        'maintenance_asset_handling_type_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function maintenanceAsset () {
        return $this->belongsTo(MaintenanceAsset::class, 'maintenance_asset_id');
    }

    public function maintenanceAssetHandlingType () {
        return $this->belongsTo(MaintenanceAssetHandlingType::class, 'maintenance_asset_handling_type_id');
    }

    public function maintenanceAssetReportImageBefore () {
        return $this->hasMany(MaintenanceAssetReportImage::class,'maintenance_asset_report_id')->where('type',1);
    }

    public function maintenanceAssetReportImageAfter () {
        return $this->hasMany(MaintenanceAssetReportImage::class,'maintenance_asset_report_id')->where('type',2);
    }
}
