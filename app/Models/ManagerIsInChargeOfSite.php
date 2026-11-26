<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as Manager;

class ManagerIsInChargeOfSite extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $table = 'manager_is_in_charge_of_sites';

    protected $fillable = [
        'manager_id',
        'site_id',
        'is_receive_whatsapp_notifications'
    ];

    protected $hidden = [
        'manager_id',
        'site_id',
        'is_receive_whatsapp_notifications'
    ];

    public function manager () {
        return $this->belongsTo(Manager::class, 'manager_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
