<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAssetComplaintImage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_asset_complaint_images';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'maintenance_asset_complaint_information_id',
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

    public function maintenanceAssetComplaintInformation () {
        return $this->belongsTo(MaintenanceAssetComplaintInformation::class, 'maintenance_asset_complaint_information_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
