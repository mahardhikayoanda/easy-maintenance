<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    protected $table = 'attendances';
    public $timestamps = false;

    protected $fillable = [
    ];

    protected $hidden = [
        'id',
        'user_id',
        'selfie_in_id',
        'selfie_out_id',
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
        "status",
        "work_hour"
    ];



    public function getWorkHourAttribute () {
        if ($this->absent_in != null and $this->absent_out != null) {
            $startTime = Carbon::parse((int) $this->absent_in );
            $finishTime = Carbon::parse((int) $this->absent_out);
            return $finishTime->diff($startTime)->format('%H:%I:%S');
        }  else {
            return "00:00:00";
        }

    }

    public function getStatusAttribute () {
        if ($this->absent_in != null) {
            if ($this->absent_out != null) {
                return "Sudah absen";
            } else {
                return "Belum absen keluar";
            }
        }  else {
            return "Belum absen";
        }

    }

    public function user () {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function selfieIn () {
        return $this->belongsTo(FileStorage::class, 'selfie_in_id');
    }

    public function selfieOut () {
        return $this->belongsTo(FileStorage::class, 'selfie_out_id');
    }
}
