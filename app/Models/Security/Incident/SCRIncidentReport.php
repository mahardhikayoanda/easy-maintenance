<?php

namespace App\Models\Security\Incident;

use App\Models\FileStorage;
use App\Models\Security\MasterData\Area;
use App\Models\Security\MasterData\AreaLocation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SCRIncidentReport extends Model
{
    use HasFactory;
    protected $table = 'scr_ir_incident_reports';
    public $timestamps = false;

    protected $fillable = [
    ];

    protected $hidden = [
        'id',
        'security_id',
        'manager_id',
        'scr_md_area_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    protected $appends = [
    ];

    public function security () {
        return $this->belongsTo(User::class, 'security_id');
    }

    public function manager () {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function securityArea () {
        return $this->belongsTo(Area::class, 'scr_md_area_id');
    }

    public function securityAreaLocation () {
        return $this->belongsTo(AreaLocation::class, 'scr_md_area_location_id');
    }

    public function incidentReportImage () {
        return $this->hasMany(SCRIncidentReportImage::class, 'scr_incident_report_id');
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'scr_ir_incident_report_images', 'scr_incident_report_id', 'photo_id');
    }
}
