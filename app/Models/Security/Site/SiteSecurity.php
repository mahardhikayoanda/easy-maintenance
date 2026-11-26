<?php

namespace App\Models\Security\Site;

use App\Models\Department\Department;
use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSecurity extends Model
{
    use HasFactory;

    protected $table = 'scr_st_site_securities';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'site_id',
        'security_id',
    ];

    protected $hidden = [
        'site_id',
        'security_id',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function security()
    {
        return $this->belongsTo(User::class, 'security_id');
    }
}
