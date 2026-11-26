<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepType extends BaseModel
{
    use HasFactory;
    protected $table = 'hsk_upk_upkeep_types';

    protected $hidden = [
        'id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];
}
