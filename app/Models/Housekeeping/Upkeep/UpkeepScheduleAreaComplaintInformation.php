<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\BaseModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UpkeepScheduleAreaComplaintInformation extends BaseModel
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'hsk_upk_upkeep_schedule_area_complaint_informations';

    protected $hidden = [
        'id',
        'upkeep_schedule_area_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'is_verified',
    ];

    public function createdBy() {
        return $this->belongsTo(User::class,'created_by');
    }

    public function upkeepScheduleArea () {
        return $this->belongsTo(UpkeepScheduleArea::class, 'upkeep_schedule_area_id');
    }

    public function upkeepScheduleAreaComplaintImages () {
        return $this->hasMany(UpkeepScheduleAreaComplaintImage::class, 'upkeep_schedule_area_complaint_information_id');
    }
}