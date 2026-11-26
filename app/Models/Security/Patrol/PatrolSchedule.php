<?php

namespace App\Models\Security\Patrol;

use App\Models\BaseModel;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PatrolSchedule extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'scr_ptr_patrol_schedules';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "patrol_type_id",
        "patrol_title_id",
        "patrol_no",
        "datetime",
        "start_datetime",
        "end_datetime",
        "status",
        "is_verified",
        "is_pending",
        "reject_remark",
        "approved_by",
        "rejected_by",
        "approved_at",
        "rejected_at",
        "is_active",
        "version",
        "created_by",
        "updated_by",
        "deleted_by",
        "created_at",
        "updated_at",
        "deleted_at",
    ];

    protected $hidden = [
        'id',
        'site_id',
        'manager_id',
        'patrol_type_id',
        'patrol_title_id',
        'created_by',
        'updated_by',
        'deleted_by',
        // 'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
    ];

    protected $appends = [
        'patrol_title_name',
        'patrol_status',
        'patrol_status_detail',
        'highlight_code',
        'datetime_utc'
    ];

    public function getDatetimeUtcAttribute () {
        return Carbon::parse((int)$this->datetime)->format('Y-m-d H:i:s');
    }

    public function getPatrolTitleNameAttribute () {
        if (isset($this->patrolTitle)) {
            $title = $this->patrolTitle->title;
        } else {
            $title = null;
        }
        return $title;
    }

    public function getHighlightCodeAttribute()
    {
        //Highlight merah untuk jadwal baru yang belum dimulai time+4 jam
        $hour_4 = ( $this->status == 1 and ($this->datetime + 4 * 3600 ) < now()->timestamp );
        //Highlight merah untuk jadwal berjalan lebih dari 12 jam belum selesai / tunda
        $hour_12 = ( in_array($this->status,[2,4]) and ($this->datetime + 12 * 3600 ) < now()->timestamp );
        if ($hour_4 or $hour_12) {
            return 'red';
        }
        return null;
    }

    public function getPatrolStatusAttribute()
    {
        switch ($this->status) {
            case 1: {
                return 'Baru';
            }
            case 2 : {
                return 'Berjalan';
            }
            case 3 : {
                return 'Approval';
            }
            case 4 : {
                return 'Tunda';
            }
            case 5 : {
                return 'Selesai';
            }
            case 6 : {
                return 'Reject';
            }
        }
    }

    public function getPatrolStatusDetailAttribute()
    {
        return [
            'label' => $this->getPatrolStatusAttribute() ?? null,
            'value' => $this->status ?? null
        ];
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function manager () {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function patrolType () {
        return $this->belongsTo(PatrolType::class, 'patrol_type_id');
    }

    public function patrolTitle () {
        return $this->belongsTo(PatrolTitle::class, 'patrol_title_id');
    }

    public function patrolScheduleAreas () {
        return $this->hasMany(PatrolScheduleArea::class, 'patrol_schedule_id')->where('deleted_at', null)->orderBy('id', 'asc');
    }

    public function securityPatrolSchedules () {
        return $this->hasMany(SecurityPatrolSchedule::class, 'patrol_schedule_id');
    }
}
