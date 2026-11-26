<?php

namespace App\Models\Security\GuestBook;

use App\Models\BaseModel;
use App\Models\Site;

class SCRVisitorCard extends BaseModel
{
    public $timestamps = false;

    protected $table = 'scr_gb_visitor_cards';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'site_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function vistor () {
        return $this->hasMany(SCRVisitor::class, 'visitor_card_id');
    }
}
