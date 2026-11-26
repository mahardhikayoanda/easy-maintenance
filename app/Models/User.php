<?php

namespace App\Models;

use App\Models\Housekeeping\Site\SiteHousekeeping;
use App\Models\Housekeeping\Site\SiteManager as HousekeepingSiteManager;
use App\Models\Security\Attendance\Attendance as SecurityAttendance;
use App\Models\Housekeeping\Attendance\Attendance as HousekeepingAttendance;
use App\Models\Housekeeping\MasterData\AreaHousekeeping;
use App\Models\Housekeeping\MasterData\AreaLocationHousekeeping;
use App\Models\Housekeeping\Site\HSKHousekeepingArea;
use App\Models\Security\MasterData\AreaLocationSecurity;
use App\Models\Security\MasterData\AreaSecurity;
use App\Models\Security\Site\SCRSecurityArea;
use App\Models\Security\Site\SiteManager;
use App\Models\Security\Site\SiteSecurity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
    * The attributes that are mass assignable.
    *
    * @var array<int, string>
    */
    public $timestamps = false;
    protected $guard = [
        'id',
    ];

    /**
    * The attributes that should be hidden for serialization.
    *
    * @var array<int, string>
    */
    protected $hidden = [
        'id',
        'photo_id',
        'password',
        'remember_token',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    /**
    * The attributes that should be cast.
    *
    * @var array<string, string>
    */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function managerIsInChargeOfSite () {
        return $this->hasMany(ManagerIsInChargeOfSite::class, 'manager_id');
    }

    public function adminIsInChargeOfSite () {
        return $this->hasMany(AdminIsInChargeOfSite::class, 'admin_id');
    }

    public function technicianIsInChargeOfSite () {
        return $this->hasMany(TechnicianIsInChargeOfSite::class, 'technician_id');
    }

    public function customerServiceIsInChargeOfSite () {
        return $this->hasMany(CustomerServiceIsInChargeOfSite::class, 'customer_service_id');
    }

    public function technicianAssetCategory () {
        return $this->hasMany(TechnicianAssetCategory::class , 'technician_id');
    }

    public function photo()
    {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }

    public function userRole()
    {
        return $this->hasOne(UserRole::class, 'user_id');
    }

    public function arrayOfSiteAccess () {
        if ($this->userRole->role_id == 2)
        return $this->technicianIsInChargeOfSite->pluck('site_id')->toArray();
        elseif ($this->userRole->role_id == -1)
        return $this->adminIsInChargeOfSite->pluck('site_id')->toArray();
        elseif ($this->userRole->role_id == -2)
        return $this->customerServiceIsInChargeOfSite->pluck('site_id')->toArray();
        elseif ($this->userRole->role_id == 7)
        return $this->siteSecurities->pluck('site_id')->toArray();
        elseif ($this->userRole->role_id == 8)
        return $this->siteHousekeepings->pluck('site_id')->toArray();
        else
        return $this->managerIsInChargeOfSite->pluck('site_id')
                ->merge($this->siteManagerSecurities->pluck('site_id'))
                ->merge($this->siteManagerHousekeepings->pluck('site_id'))
                ->unique()
                ->values()
                ->toArray();
    }

    public function technicianSite () {
        return $this->belongsToMany(Site::class, 'technician_is_in_charge_of_sites', 'technician_id', 'site_id');
    }

    public function managerSite () {
        return $this->belongsToMany(Site::class, 'manager_is_in_charge_of_sites', 'manager_id', 'site_id');
    }

    public function adminSite () {
        return $this->belongsToMany(Site::class, 'admin_is_in_charge_of_sites', 'admin_id', 'site_id');
    }

    public function customerServiceSite () {
        return $this->belongsToMany(Site::class, 'customer_service_is_in_charge_of_sites', 'customer_service_id', 'site_id');
    }

    public function assetCategory () {
        return $this->belongsToMany(AssetCategory::class, 'technician_asset_categories', 'technician_id', 'asset_category_id');
    }

    public function siteSecurities() {
        return $this->hasMany(SiteSecurity::class, 'security_id');
    }

    public function siteHousekeepings() {
        return $this->hasMany(SiteHousekeeping::class, 'housekeeping_id');
    }

    public function attendance() {
        if (in_array($this->userRole->role_id, [1,2,3,4,5,6])) {
            return $this->hasMany(Attendance::class, 'user_id');
        }else if ($this->userRole->role_id == 7) {
            return $this->hasMany(SecurityAttendance::class, 'security_id');
        }else if ($this->userRole->role_id == 8) {
            return $this->hasMany(HousekeepingAttendance::class, 'housekeeping_id');
        }
    }

    public function siteManagerSecurities () {
        return $this->hasMany(SiteManager::class, 'manager_id');
    }

    public function siteManagerHousekeepings () {
        return $this->hasMany(HousekeepingSiteManager::class, 'manager_id');
    }

    public function areaLocationSecurity () {
        return $this->hasMany(AreaLocationSecurity::class , 'security_id');
    }

    public function areaLocationHousekeeping () {
        return $this->hasMany(AreaLocationHousekeeping::class , 'housekeeping_id');
    }
}

