<?php

namespace App\Models\Security\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\User;

class Attendance extends BaseModel
{
    protected $table = 'scr_atd_attendances';

    protected $hidden = [
        'id',
        'security_id',
        'photo_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => AttendanceType::class,
            'created_at' => 'datetime:U',
            'updated_at' => 'datetime:U',
            'deleted_at' => 'datetime:U',
        ];
    }

    public function security()
    {
        return $this->belongsTo(User::class, 'security_id');
    }

    public function photo()
    {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
