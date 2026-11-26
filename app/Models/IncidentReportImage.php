<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentReportImage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'incident_report_images';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'incident_report_id',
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
        return $this->belongsTo(IncidentReport::class, 'incident_report_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
