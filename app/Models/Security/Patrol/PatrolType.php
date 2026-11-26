<?php

namespace App\Models\Security\Patrol;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatrolType extends BaseModel
{
    use HasFactory;
    protected $table = 'scr_ptr_patrol_types';

    protected $hidden = [
        'id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
    ];
}
