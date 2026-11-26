<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use App\Models\Site;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepSchedule extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'hsk_upk_upkeep_schedules';

    protected $fillable = [
        "uuid",
        "site_id",
        "manager_id",
        "upkeep_type_id",
        "upkeep_title_id",
        "upkeep_no",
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
        'upkeep_type_id',
        'upkeep_title_id',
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
        'upkeep_title_name',
        'upkeep_status',
        'upkeep_status_detail',
        'highlight_code',
        'datetime_utc'
    ];

    public function getDatetimeUtcAttribute () {
        return Carbon::parse((int)$this->datetime)->format('Y-m-d H:i:s');
    }

    public function getUpkeepTitleNameAttribute () {
        if (isset($this->upkeepTitle)) {
            $title = $this->upkeepTitle->title;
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

    public function getUpkeepStatusAttribute()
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
        }
    }

    public function getUpkeepStatusDetailAttribute()
    {
        return [
            'label' => $this->getUpkeepStatusAttribute() ?? null,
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

    public function upkeepType () {
        return $this->belongsTo(UpkeepType::class, 'upkeep_type_id');
    }

    public function upkeepTitle () {
        return $this->belongsTo(UpkeepTitle::class, 'upkeep_title_id');
    }

    public function upkeepScheduleAreas () {
        return $this->hasMany(UpkeepScheduleArea::class, 'upkeep_schedule_id')->where('deleted_at', null)->orderBy('id', 'asc');
    }

    public function housekeepingUpkeepSchedules () {
        return $this->hasMany(HousekeepingUpkeepSchedule::class, 'upkeep_schedule_id');
    }
}
