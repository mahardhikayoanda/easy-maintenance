<?php

namespace App\Models\Housekeeping\MasterData;

use App\Enums\MasterData\CheckUpItemStatus;
use App\Models\BaseModel;

class CheckUpItem extends BaseModel
{
    protected $table = 'hsk_md_check_up_items';

    protected function casts(): array
    {
        return [
            'status' => CheckUpItemStatus::class,
            'created_at' => 'datetime:U',
            'updated_at' => 'datetime:U',
            'deleted_at' => 'datetime:U',
        ];
    }

    public function checkUpItemConditions()
    {
        return $this->hasMany(CheckUpItemCondition::class, 'check_up_item_id');
    }

    public function checkUpTemplateItems()
    {
        return $this->hasMany(CheckUpTemplateItem::class, 'check_up_item_id');
    }

    public function checkUpItemAreas()
    {
        return $this->hasMany(CheckUpItemArea::class, 'check_up_item_id');
    }
}
