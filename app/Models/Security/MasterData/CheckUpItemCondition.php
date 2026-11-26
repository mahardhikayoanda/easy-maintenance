<?php

namespace App\Models\Security\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckUpItemCondition extends Model
{
    use HasFactory;

    protected $table = 'scr_md_check_up_item_conditions';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'check_up_item_id',
        'condition',
    ];

    protected $hidden = [
        'check_up_item_id',
    ];

    public function checkUpItem()
    {
        return $this->belongsTo(CheckUpItem::class, 'check_up_item_id');
    }
}
