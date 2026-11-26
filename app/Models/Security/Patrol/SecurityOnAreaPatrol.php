<?php

namespace App\Models\Security\Patrol;

use App\Models\Security\Patrol\PatrolScheduleArea;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityOnAreaPatrol extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'scr_ptr_security_on_area_patrols';
    public $timestamps = false;

    protected $fillable = [
        'patrol_schedule_area_id',
        'security_id'
    ];

    protected $hidden = [
        'patrol_schedule_area_id',
        'security_id'
    ];

    public function patrolScheduleArea () {
        return $this->belongsTo(PatrolScheduleArea::class, 'patrol_schedule_area_id');
    }

    public function security () {
        return $this->belongsTo(User::class, 'security_id');
    }
}
