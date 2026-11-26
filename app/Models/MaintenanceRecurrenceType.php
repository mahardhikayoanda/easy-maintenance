<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceRecurrenceType extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'maintenance_recurrence_types';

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
