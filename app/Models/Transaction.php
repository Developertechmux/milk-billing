<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'transaction_date','voucher_type','voucher_no','narration'
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
