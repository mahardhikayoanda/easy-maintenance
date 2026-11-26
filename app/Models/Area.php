<?php

namespace App\Models;

use App\Models\Security\MasterData\Area as SecurityArea;
use App\Models\Security\MasterData\CheckUpTemplate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'areas';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    protected $appends = [
        'count_asset'
    ];

    public function getCountAssetAttribute () {
        return $this->siteAsset->count();
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function areaSiteAsset () {
        return $this->hasMany(AreaSiteAsset::class, 'area_id')->where('deleted_at',null);
    }

    public function siteAsset () {
        return $this->belongsToMany(SiteAsset::class, 'area_site_assets', 'area_id', 'site_asset_id')
        ->where('area_site_assets.deleted_at',null);
    }

    public function areaSecurityArea () {
        return $this->hasMany(AreaSecurityArea::class, 'area_id');
    }

    public function areaHousekeepingArea () {
        return $this->hasMany(AreaHousekeepingArea::class, 'area_id');
    }
}
