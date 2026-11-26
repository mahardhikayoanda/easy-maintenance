<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAssetReportImage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_asset_report_images';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'maintenance_asset_report_id',
        'photo_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function maintenanceAssetReport () {
        return $this->belongsTo(maintenanceAssetReport::class, 'maintenance_asset_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
