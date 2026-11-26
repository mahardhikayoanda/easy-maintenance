<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HandlingTypeTemplate extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'handling_type_templates';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_id',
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

    public function handlingTypeTemplateItem () {
        return $this->hasMany(HandlingTypeTemplateItem::class, 'handling_type_template_id');
    }

    public function siteAsset () {
        return $this->hasMany(SiteAsset::class, 'site_asset_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function assetCategory () {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function assetSubCategory () {
        return $this->belongsTo(AssetSubCategory::class, 'asset_sub_category_id');
    }

}
