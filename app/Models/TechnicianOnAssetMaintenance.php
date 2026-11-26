<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as Technician;

class TechnicianOnAssetMaintenance extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'technician_on_asset_maintenances';
    public $timestamps = false;

    protected $fillable = [
        'maintenance_asset_id',
        'technician_id'
    ];

    protected $hidden = [
        'maintenance_asset_id',
        'technician_id',
    ];

    public function maintenanceAsset () {
        return $this->belongsTo(MaintenanceAsset::class, 'maintenance_asset_id');
    }

    public function technician () {
        return $this->belongsTo(Technician::class, 'technician_id');
    }
}
