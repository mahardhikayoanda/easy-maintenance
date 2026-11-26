<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use App\Models\Housekeeping\MasterData\Area;
use App\Models\Housekeeping\MasterData\AreaLocation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepScheduleArea extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'hsk_upk_upkeep_schedule_areas';

    protected $hidden = [
        'id',
        'upkeep_schedule_id',
        'area_id',
        'area_location_id',
        'housekeeping_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
    ];

    protected $appends = [
        'upkeep_schedule_area_status_detail',
        'upkeep_schedule_area_status',
    ];

    public function getUpkeepScheduleAreaStatusAttribute()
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

    public function getUpkeepScheduleAreaStatusDetailAttribute()
    {
        return [
            'label' => $this->getUpkeepScheduleAreaStatusAttribute() ?? null,
            'value' => $this->status ?? null
        ];
    }

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function housekeeping() {
        return $this->belongsTo(User::class,'housekeeping_id');
    }

    public function upkeepSchedule () {
        return $this->belongsTo(UpkeepSchedule::class, 'upkeep_schedule_id');
    }

    public function area () {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function areaLocation () {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }

    public function housekeepingOnAreaUpkeep () {
        return $this->hasMany(HousekeepingOnAreaUpkeep::class, 'upkeep_schedule_area_id');
    }

    public function upkeepScheduleAreaReports () {
        return $this->hasMany(UpkeepScheduleAreaReport::class, 'upkeep_schedule_area_id')->where('deleted_at', null)->orderBy('id', 'asc');
    }

    public function upkeepScheduleAreaComplaintInformation () {
        return $this->hasMany(UpkeepScheduleAreaComplaintInformation::class, 'upkeep_schedule_area_id')->orderBy('id', 'asc');
    }
}
