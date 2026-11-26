<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'notifications';

    protected $fillable = [
        'uuid',
        'is_read',
        'user_id',
        'source_id',
        'data',
        'notification_type_id',
        'is_pending',
        'title',
        'text',
        'url',
        'created_at'
    ];

    protected $hidden = [
        'id',
        'user_id',
        'source_id',
        'data',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    protected $appends = [
        'additional_information',
    ];

    public function getAdditionalInformationAttribute()
    {
        return json_decode($this->data,true);
    }

    public function user () {
        return $this->belongsTo(User::class, 'user_id');
    }

}
