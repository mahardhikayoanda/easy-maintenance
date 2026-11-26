<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetCategory extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'asset_categories';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function assetSubCategory () {
        return $this->hasMany(AssetSubCategory::class, 'asset_category_id');
    }

    public function siteAsset () {
        return $this->hasMany(SiteAsset::class, 'asset_category_id');
    }

    public function technicianAssetCategory () {
        return $this->hasMany(TechnicianAssetCategory::class , 'asset_category_id');
    }

    public function technician () {
        return $this->belongsToMany(User::class, 'technician_asset_categories', 'asset_category_id', 'technician_id');
    }
}
