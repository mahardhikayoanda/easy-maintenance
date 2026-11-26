<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceSchedule extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'maintenance_schedules';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "maintenance_type_id",
        "maintenance_no",
        "site_name",
        "site_address",
        "datetime",
        "status",
        "is_verified",
        "is_pending",
        "is_active",
        "version",
        "created_by",
        "updated_by",
        "deleted_by",
        "created_at",
        "updated_at",
        "deleted_at",
    ];

    protected $hidden = [
        'id',
        'site_id',
        'manager_id',
        'maintenance_type_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
        'version'
    ];

    // protected $cast = [
    //     'datetime' => 'date: d F y H:i:s'
    // ];


    protected $appends = [
        'maintenance_status',
        'highlight_code',
        'datetime_utc'
    ];

    public function getDatetimeUtcAttribute () {
        return Carbon::parse((int)$this->datetime)->format('Y-m-d H:i:s');
    }

    public function getHighlightCodeAttribute()
    {
        //Highlight merah untuk jadwal baru yang belum dimulai time+4 jam
        $hour_4 = ( $this->status == 1 and ($this->datetime + 4 * 3600 ) < now()->timestamp );
        //Highlight merah untuk jadwal berjalan lebih dari 12 jam belum selesai / tunda
        $hour_12 = ( in_array($this->status,[2,4]) and ($this->datetime + 12 * 3600 ) < now()->timestamp );
        if ($hour_4 or $hour_12) {
            return 'red';
        }
        return null;
    }

    public function getMaintenanceStatusAttribute()
    {
        switch ($this->status) {
            case 1: {
                return 'Baru';
            }
            case 2 : {
                return 'Berjalan';
            }
            case 3 : {
                return 'Approval';
            }
            case 4 : {
                return 'Tunda';
            }
            case 5 : {
                return 'Selesai';
            }
        }
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function manager () {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function maintenanceType () {
        return $this->belongsTo(MaintenanceType::class, 'maintenance_type_id');
    }

    public function maintenanceAsset() {
        return $this->hasMany(MaintenanceAsset::class, 'maintenance_schedule_id');
    }

    public function technicianWhoInChargeOfMaintenance() {
        return $this->hasMany(TechnicianWhoInChargeOfMaintenance::class, 'maintenance_schedule_id');
    }

    public function maintenanceTitle () {
        return $this->belongsTo(MaintenanceTitle::class, 'maintenance_title_id');
    }
}
