<?php

namespace App\Models;

use App\Models\Security\GuestBook\SCRVisitorCard;
use App\Models\Security\Site\SiteSecurity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $table = 'sites';
    public $timestamps = false;

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_category_id',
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

    public function siteCategory() {
        return $this->belongsTo(SiteCategory::class, 'site_category_id');
    }

    public function managerIsInChargeOfSite () {
        return $this->hasMany(ManagerIsInChargeOfSite::class, 'site_id');
    }

    public function siteAsset () {
        return $this->hasMany(SiteAsset::class, 'site_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }

    public function siteSecurities() {
        return $this->hasMany(SiteSecurity::class, 'site_id');
    }

    public function visitorCard() {
        return $this->hasMany(SCRVisitorCard::class, 'site_id');
    }
}
