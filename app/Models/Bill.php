<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $fillable = [
        'customer_id',
        'start_date',
        'end_date',
        'total_delivered_litres',
        'default_quantity',
        'total_skipped',
        'total_extra_litres',
        'total_less_litres',
        'bill_amount',
        'previous_due',
        'total_payable',
        'billing_type',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'total_delivered_litres' => 'decimal:2',
        'default_quantity' => 'decimal:2',
        'total_extra_litres' => 'decimal:2',
        'total_less_litres' => 'decimal:2',
        'bill_amount' => 'decimal:2',
        'previous_due' => 'decimal:2',
        'total_payable' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
