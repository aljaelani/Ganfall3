<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'amount',
        'expense_date',
        'category',
        'notes',
        'payment_method',
    ];

    // Casts tanggal agar dibaca sebagai objek Carbon/Date oleh Laravel
    protected $casts = [
        'expense_date' => 'date',
    ];
}
