<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HandlingTypeTemplateItem extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $table = 'handling_type_template_items';

    protected $fillable = [];

    protected $hidden = [
        'id',
        'handling_type_template_id',
        'maintenance_asset_handling_type_id',
        'created_by',
        'updated_by',
        'deleted_by',
        'created_at',
        'updated_at',
        'deleted_at',
        'is_active',
        'version'
    ];

    public function handlingTypeTemplate () {
        return $this->belongsTo(HandlingTypeTemplate::class, 'handling_type_template_id');
    }

    public function maintenanceAssetHandlingType () {
        return $this->belongsTo(MaintenanceAssetHandlingType::class, 'maintenance_asset_handling_type_id');
    }
}
