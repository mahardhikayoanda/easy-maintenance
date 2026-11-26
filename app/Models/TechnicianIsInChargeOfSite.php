<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as Technician;

class TechnicianIsInChargeOfSite extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'technician_is_in_charge_of_sites';
    public $timestamps = false;

    protected $fillable = [
        'technician_id',
        'site_id'
    ];

    protected $hidden = [
        'technician_id',
        'site_id',
    ];

    public function technician () {
        return $this->belongsTo(Technician::class, 'technician_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
