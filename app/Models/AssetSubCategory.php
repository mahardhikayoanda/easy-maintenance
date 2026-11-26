<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetSubCategory extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'asset_sub_categories';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'asset_category_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function assetCategory () {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function siteAsset () {
        return $this->hasMany(SiteAsset::class, 'asset_sub_category_id');
    }
}
