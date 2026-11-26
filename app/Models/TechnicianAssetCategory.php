<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TechnicianAssetCategory extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    protected $table = 'technician_asset_categories';
    public $timestamps = false;

    protected $fillable = [
        'technician_id',
        'asset_category_id'
    ];

    protected $hidden = [
        'technician_id',
        'asset_category_id'
    ];

    public function technician () {
        return $this->belongsTo(User::class, 'technician_id');
    }

    public function assetCategory () {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }
}
