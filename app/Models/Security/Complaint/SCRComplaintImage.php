<?php

namespace App\Models\Security\Complaint;

use App\Models\BaseModel;
use App\Models\FileStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SCRComplaintImage extends BaseModel
{
    use HasFactory;
    protected $table = 'scr_cmp_complaint_images';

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
        return $this->belongsTo(SCRComplaint::class, 'complaint_id');
    }

    public function photo_id () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
