<?php

namespace App\Models;

use App\Models\Security\Site\SiteSecurity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends Model
{
    use HasFactory, SoftDeletes;
    protected $table = 'roles';
    public $timestamps = false;

    protected $guard = ['id'];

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

    public static function listActiveRole (Array $role_id = [1]) {
        return Role::whereNotIn('id',$role_id)->where('is_active',1)->where('deleted_at',null)->orderBy('name','asc')->get();
    }

    public function userRole () {
        return $this->hasMany(UserRole::class, 'role_id');
    }

    public function rolePermission () {
        return $this->hasMany(RolePermission::class, 'role_id');
    }

    public function siteSecurities() {
        return $this->hasMany(SiteSecurity::class, 'role_id');
    }
}
