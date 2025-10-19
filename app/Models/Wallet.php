<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{

    protected $fillable = [
        'account_number',
        'current_amount',
        'user_id'
    ];
}
