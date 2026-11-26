<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AreaSiteAsset extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $table = 'area_site_assets';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'area_id',
        'site_asset_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function area () {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function siteAsset () {
        return $this->belongsTo(SiteAsset::class, 'site_asset_id');
    }
}
