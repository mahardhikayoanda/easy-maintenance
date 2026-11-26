<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as Technician;

class TechnicianWhoInChargeOfMaintenance extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'technician_who_in_charge_of_maintenances';
    public $timestamps = false;

    protected $fillable = [
        'maintenance_schedule_id',
        'technician_id'
    ];

    protected $hidden = [
        'maintenance_schedule_id',
        'technician_id',
    ];

    public function maintenanceSchedule () {
        return $this->belongsTo(MaintenanceSchedule::class, 'maintenance_schedule_id');
    }

    public function technician () {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
}
