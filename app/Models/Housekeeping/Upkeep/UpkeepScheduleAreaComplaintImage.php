<?php

namespace App\Models\Housekeeping\Upkeep;

use App\Models\FileStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UpkeepScheduleAreaComplaintImage extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'hsk_upk_upkeep_schedule_area_complaint_images';
    public $timestamps = false;

    protected $fillable = [
        'upkeep_schedule_area_complaint_information_id',
        'photo_id'
    ];

    protected $hidden = [
        'upkeep_schedule_area_complaint_information_id',
        'photo_id'
    ];

    public function upkeepScheduleAreaComplaintInformation () {
        return $this->belongsTo(UpkeepScheduleAreaComplaintInformation::class, 'upkeep_schedule_area_complaint_information_id');
    }

    public function photo () {
        return $this->belongsTo(FileStorage::class, 'photo_id');
    }
}
