<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplaintImage extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'complaint_images';

    protected $fillable = [
        'complaint_id',
        'photo_id'
    ];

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
        return $this->belongsTo(Complaint::class, 'complaint_id');
    }

    public function photo_id () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
