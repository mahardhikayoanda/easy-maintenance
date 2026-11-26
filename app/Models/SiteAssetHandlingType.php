<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteAssetHandlingType extends Model
{
    use HasFactory;
    protected $table = 'site_asset_handling_types';
    public $timestamps = false;

    protected $fillable = [
        'site_asset_id',
        'maintenance_asset_handling_type_id'
    ];

    protected $hidden = [
        'site_asset_id',
        'maintenance_asset_handling_type_id'
    ];

    public function siteAssset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function maintenanceAssetHandlingType () {
        return $this->belongsTo(MaintenanceAssetHandlingType::class, 'maintenance_asset_handling_type_id');
    }

}
