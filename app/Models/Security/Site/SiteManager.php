<?php

namespace App\Models\Security\Site;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteManager extends Model
{
    use HasFactory;

    protected $table = 'scr_st_site_managers';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'site_id',
        'manager_id',
        'is_receive_whatsapp_notifications',
    ];

    protected $hidden = [
        // 'site_id',
        // 'manager_id',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
