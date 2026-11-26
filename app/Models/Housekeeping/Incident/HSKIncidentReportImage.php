<?php

namespace App\Models\Housekeeping\Incident;

use App\Models\BaseModel;
use App\Models\FileStorage;

class HSKIncidentReportImage extends BaseModel
{
    protected $table = 'hsk_ir_incident_report_images';

    protected $hidden = [
        'id',
        'hsk_incident_report_id',
        'photo_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function incidentReport()
    {
        return $this->belongsTo(HSKIncidentReport::class, 'hsk_incident_report_id');
    }

    public function photo()
    {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
