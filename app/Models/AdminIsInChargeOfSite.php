<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as Admin;

class AdminIsInChargeOfSite extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'admin_is_in_charge_of_sites';
    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'site_id',
        'is_receive_whatsapp_notifications'
    ];

    protected $hidden = [
        'admin_id',
        'site_id',
        'is_receive_whatsapp_notifications'
    ];

    public function admin () {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
