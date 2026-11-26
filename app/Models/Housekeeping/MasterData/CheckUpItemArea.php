<?php

namespace App\Models\Housekeeping\MasterData;

use App\Models\Housekeeping\MasterData\CheckUpItem;
use Illuminate\Database\Eloquent\Model;

class CheckUpItemArea extends Model
{
    protected $table = 'hsk_md_check_up_item_areas';
    public $timestamps = false;

    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    public function checkUpItem()
    {
        return $this->belongsTo(CheckUpItem::class, 'check_up_item_id');
    }
}
