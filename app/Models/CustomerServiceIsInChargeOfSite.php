<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User as CustomerService;

class CustomerServiceIsInChargeOfSite extends Model
{
    use HasFactory;
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $table = 'customer_service_is_in_charge_of_sites';

    protected $fillable = [
        'customer_service_id',
        'site_id'
    ];

    protected $hidden = [
        'customer_service_id',
        'site_id',
    ];

    public function customerService () {
        return $this->belongsTo(CustomerService::class, 'customer_service_id');
    }

    public function site () {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
