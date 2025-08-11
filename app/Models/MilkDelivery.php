<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MilkDelivery extends Model
{

    protected $fillable = [
        'customer_id',
        'date',
        'litres',
        'status',
        'notes'
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}