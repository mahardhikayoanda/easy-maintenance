<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteAsset extends Model
{
    use HasFactory;

    protected $table = 'site_assets';
    public $timestamps = false;

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_id',
        'asset_brand_id',
        'asset_category_id',
        'asset_sub_category_id',
        'handling_type_template_id',
        'code',
        'qr_string',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function assetFile () {
        return $this->hasMany(SiteAssetFile::class, 'site_asset_id')->where('deleted_at',null);
    }

    public function assetImage () {
        return $this->hasMany(SiteAssetImage::class, 'site_asset_id')->where('deleted_at',null);
    }

    public function siteAssetHandlingType () {
        return $this->hasMany(SiteAssetHandlingType::class, 'site_asset_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function assetBrand () {
        return $this->belongsTo(AssetBrand::class, 'asset_brand_id');
    }

    public function assetCategory () {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function assetSubCategory () {
        return $this->belongsTo(AssetSubCategory::class, 'asset_sub_category_id');
    }

    public function handlingTypeTemplate () {
        return $this->belongsTo(HandlingTypeTemplate::class, 'handling_type_template_id');
    }

    public function areaSiteAsset () {
        return $this->hasMany(AreaSiteAsset::class,'site_asset_id')->where('deleted_at',null);
    }

}
