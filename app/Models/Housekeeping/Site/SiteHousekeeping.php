<?php

namespace App\Models\Housekeeping\Site;

use App\Models\Site;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteHousekeeping extends Model
{
    use HasFactory;

    protected $table = 'hsk_st_site_housekeepings';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'site_id',
        'housekeeping_id',
    ];

    protected $hidden = [
        'site_id',
        'housekeeping_id',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function housekeeping()
    {
        return $this->belongsTo(User::class, 'housekeeping_id');
    }
}
