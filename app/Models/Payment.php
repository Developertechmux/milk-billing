<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
protected $fillable = [
    'customer_id',
    'bill_id',
    'paid_amount',
    'remaining_amount',
    'note',
];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function bill(){
        return $this->belongsTo(Bill::class);
    }

    public function getRemainingAmountAttribute()
    {
        return round($this->total_amount - $this->paid_amount, 2);
    }
}