<?php

namespace App\Models\Security\GuestBook;

use App\Models\BaseModel;
use App\Models\FileStorage;
use App\Models\User;

class SCRVisitor extends BaseModel
{
    public $timestamps = false;

    protected $table = 'scr_gb_visitors';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'visitor_card_id',
        'photo_in_id',
        'photo_out_id',
        'guest_identity_card_id',
        'check_in_by',
        'check_out_by',
        'guest_identity_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function photoIn () {
        return $this->belongsTo(FileStorage::class, 'photo_in_id');
    }

    public function photoOut () {
        return $this->belongsTo(FileStorage::class, 'photo_out_id');
    }

    public function guestIdentityCard () {
        return $this->belongsTo(FileStorage::class, 'guest_identity_card_id');
    }

    public function visitorCard () {
        return $this->belongsTo(SCRVisitorCard::class, 'visitor_card_id');
    }

    public function checkInBy()
    {
        return $this->belongsTo(User::class, 'check_in_by');
    }

    public function checkOutBy()
    {
        return $this->belongsTo(User::class, 'check_in_by');
    }
}