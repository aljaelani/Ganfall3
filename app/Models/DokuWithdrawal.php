<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokuWithdrawal extends Model
{
    protected $fillable = [
        'amount',
        'fee',
        'withdrawal_date',
        'received_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'withdrawal_date' => 'date',
        'received_date' => 'date',
    ];
}
