<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAssetComplaintInformation extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_asset_complaint_informations';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'maintenance_asset_id',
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

    public function maintenanceAssetComplaintImage () {
        return $this->hasMany(MaintenanceAssetComplaintImage::class, 'maintenance_asset_complaint_information_id');
    }

}
