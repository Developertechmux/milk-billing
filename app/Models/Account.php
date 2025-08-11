<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    protected $fillable = [
       'code','name','type','normal_balance','opening_balance'
       ];

    public function transactionDetails()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
