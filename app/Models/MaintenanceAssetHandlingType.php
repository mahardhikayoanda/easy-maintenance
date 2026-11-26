<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAssetHandlingType extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_asset_handling_types';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'asset_category_id',
        'asset_sub_category_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function siteAssetHandlingType () {
        return $this->hasMany(SiteAssetHandlingType::class, 'maintenance_asset_handling_type_id');
    }

    public function assetCategory () {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function assetSubCategory () {
        return $this->belongsTo(AssetSubCategory::class, 'asset_sub_category_id');
    }

}
