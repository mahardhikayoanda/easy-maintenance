<?php

namespace App\Models\Housekeeping\MasterData;

use App\Enums\MasterData\CheckUpTemplateStatus;
use App\Models\BaseModel;
use App\Models\Site;

class CheckUpTemplate extends BaseModel
{
    protected $table = 'hsk_md_check_up_templates';

    protected $hidden = [
        'id',
        'site_id',
        'area_location_id',
        'area_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => CheckUpTemplateStatus::class,
            'created_at' => 'datetime:U',
            'updated_at' => 'datetime:U',
            'deleted_at' => 'datetime:U',
        ];
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function areaLocation()
    {
        return $this->belongsTo(AreaLocation::class, 'area_location_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function checkUpTemplateItems()
    {
        return $this->hasMany(CheckUpTemplateItem::class, 'check_up_template_id');
    }
}
