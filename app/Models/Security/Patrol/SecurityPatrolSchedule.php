<?php

namespace App\Models\Security\Patrol;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SecurityPatrolSchedule extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'scr_ptr_security_patrol_schedules';
    public $timestamps = false;

    protected $fillable = [
        'patrol_schedule_id',
        'security_id'
    ];

    protected $hidden = [
        'patrol_schedule_id',
        'security_id',
    ];

    public function patrolSchedule () {
        return $this->belongsTo(PatrolSchedule::class, 'patrol_schedule_id');
    }

    public function security () {
        return $this->belongsTo(User::class, 'security_id');
    }
}
