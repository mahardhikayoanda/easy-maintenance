<?php

namespace App\Models\Security\Complaint;

use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\Security\MasterData\Area as SCRArea;
use App\Models\Security\MasterData\AreaLocation as SCRAreaLocation;
use App\Models\Security\Patrol\PatrolSchedule;
use App\Models\User;
use App\Models\Security\Complaint\SCRComplaintImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SCRComplaint extends BaseModel
{
    use HasFactory;

    protected $table = 'scr_cmp_complaints';
    protected $hidden = [
        'id',
        'manager_id',
        'area_id',
        'area_location_id',
        'patrol_schedule_id',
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

    public function patrolSchedule () {
        return $this->belongsTo(PatrolSchedule::class, 'patrol_schedule_id');
    }

    public function area () {
        return $this->belongsTo(SCRArea::class, 'area_id');
    }

    public function areaLocation () {
        return $this->belongsTo(SCRAreaLocation::class, 'area_location_id');
    }

    public function complaintImage () {
        return $this->hasMany(SCRComplaintImage::class, 'complaint_id')->where('deleted_at', null);
    }

    public function image () {
        return $this->belongsToMany(FileStorage::class, 'scr_cmp_complaint_images', 'complaint_id', 'photo_id')->whereNull('scr_cmp_complaint_images.deleted_at');
    }
}
