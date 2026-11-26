<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepRecurrenceType extends BaseModel
{
    use HasFactory;
    protected $table = 'hsk_upk_upkeep_recurrence_types';

    protected $fillable = [];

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
