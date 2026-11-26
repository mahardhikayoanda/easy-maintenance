<?php

namespace App\Models\Housekeeping\Complaint;

use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\Housekeeping\Complaint\HSKComplaint;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HSKComplaintImage extends BaseModel
{
    use HasFactory;
    protected $table = 'hsk_cmp_complaint_images';

    protected $hidden = [
        'id',
        'complaint_id',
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

    public function complaint () {
        return $this->belongsTo(HSKComplaint::class, 'complaint_id');
    }

    public function photo_id () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
