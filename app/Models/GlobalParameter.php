<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalParameter extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $table = 'global_parameters';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'code',
        'type',
        'editor_type',
        'description',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_used',
        'filesystem',
        'segment',
        'remark',
        'version'
    ];
}
