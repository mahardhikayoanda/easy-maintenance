<?php

namespace App\Models\Housekeeping\Attendance;

use App\Enums\Attendance\AttendanceType;
use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\User;

class Attendance extends BaseModel
{
    protected $table = 'hsk_atd_attendances';

    protected $hidden = [
        'id',
        'housekeeping_id',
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

    public function housekeeping()
    {
        return $this->belongsTo(User::class, 'housekeeping_id');
    }

    public function photo()
    {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
