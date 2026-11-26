<?php

namespace App\Models\Housekeeping\Complaint;

use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\Housekeeping\MasterData\Area as HSKArea;
use App\Models\Housekeeping\MasterData\AreaLocation as HSKAreaLocation;
use App\Models\Housekeeping\Upkeep\UpkeepSchedule;
use App\Models\User;
use App\Models\Housekeeping\Complaint\HSKComplaintImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HSKComplaint extends BaseModel
{
    use HasFactory;

    protected $table = 'hsk_cmp_complaints';
    protected $hidden = [
        'id',
        'manager_id',
        'area_id',
        'area_location_id',
        'upkeep_schedule_id',
        'status',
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
        'status_name',
        'source_name'
    ];

    public function getStatusNameAttribute () {
        switch ($this->status) {
            case 1:
                return 'Pending';
                break;
            case 2:
                return 'Waiting Approval';
                break;
            case 3:
                return 'Accept';
                break;
            case 4:
                return 'Reject';
                break;
            default:
                return '-';
                break;
        }
    }

    public function getSourceNameAttribute() {
        switch ($this->source) {
            case 1:
                return 'Internal';
                break;
            case 2:
                return 'External';
                break;
            default:
                return '-';
                break;
        }
    }

    public function manager () {
        return $this->belongsTo(User::class,'manager_id');
    }

    public function upkeepSchedule () {
        return $this->belongsTo(UpkeepSchedule::class, 'upkeep_schedule_id');
    }

    public function area () {
        return $this->belongsTo(HSKArea::class, 'area_id');
    }

    public function areaLocation () {
        return $this->belongsTo(HSKAreaLocation::class, 'area_location_id');
    }

    public function complaintImage () {
        return $this->hasMany(HSKComplaintImage::class, 'complaint_id')->where('deleted_at', null);
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'hsk_cmp_complaint_images', 'complaint_id', 'photo_id')->whereNull('hsk_cmp_complaint_images.deleted_at');
    }
}
