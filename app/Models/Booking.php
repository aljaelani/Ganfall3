<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'customer_name_manual', // 🛠️ Ditambahkan agar bisa di-insert saat booking online
        'barber_id',
        'booking_date',
        'start_time',
        'total_price',
        'tip_amount',
        'status',
        'payment_status',
        'snap_token',           // 💳 Ditambahkan untuk menyimpan token pembayaran Midtrans Snap
        'type',
        'payment_method',
    ];

    // Relasi ke User (Customer)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Barber
    public function barber(): BelongsTo
    {
        return $this->belongsTo(Barber::class);
    }

    // Relasi Many-to-Many ke Services
    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'booking_service');
    }
}