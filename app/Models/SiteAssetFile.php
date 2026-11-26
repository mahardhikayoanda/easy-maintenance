<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteAssetFile extends Model
{
    use HasFactory;

    protected $table = 'site_asset_files';
    public $timestamps = false;

    protected $fillable = [];

    protected $hidden = [
        'id',
        'file_id',
        'site_asset_id',
        'code',
        'address',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }

    public function file () {
        return $this->belongsTo(FileStorage::class, 'file_id');
    }
}
