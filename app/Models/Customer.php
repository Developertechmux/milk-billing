<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
        protected $fillable = [
        'name',
        'whatsapp',
        'bill_type',
        'address',
        'default_quantity',
        'active',
    ];
    public function milkDeliveries()
{
    return $this->hasMany(MilkDelivery::class);
}
    public function bills()
{
    return $this->hasMany(Bill::class);
}
}