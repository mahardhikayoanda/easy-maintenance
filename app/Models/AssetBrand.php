<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetBrand extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'asset_brands';

    protected $fillable = [];

    protected $hidden = [
        'id',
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

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }

    public function siteAsset () {
        return $this->hasMany(SiteAsset::class, 'site_asset_id');
    }
}
