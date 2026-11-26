<?php

namespace App\Models\Security\Incident;

use App\Models\FileStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SCRIncidentReportImage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'scr_ir_incident_report_images';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'scr_incident_report_id',
        'photo_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function incidentReport () {
        return $this->belongsTo(SCRIncidentReport::class, 'scr_incident_report_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
