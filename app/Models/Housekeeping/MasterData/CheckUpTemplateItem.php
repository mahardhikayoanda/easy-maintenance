<?php

namespace App\Models\Housekeeping\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckUpTemplateItem extends Model
{
    use HasFactory;

    protected $table = 'hsk_md_check_up_template_items';
    protected $primaryKey = null;

    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'check_up_template_id',
        'check_up_item_id',
    ];

    protected $hidden = [
        'check_up_template_id',
        'check_up_item_id',
    ];

    public function checkUpTemplate()
    {
        return $this->belongsTo(CheckUpTemplate::class, 'check_up_template_id');
    }

    public function checkUpItem()
    {
        return $this->belongsTo(CheckUpItem::class, 'check_up_item_id');
    }
}
