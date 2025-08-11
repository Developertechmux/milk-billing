<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'active',
        'balance',
        'payment_terms',
        'account_id',
        'created_by'
        ];
}
