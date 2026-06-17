<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Properti Mass Assignment (Fillable) Tradisional
     * Dijamin 100% terbaca oleh Livewire Volt & Laravel Controller
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'is_locked',
        'password',
        'phone_number', // 👈 Terdaftar dengan aman di sini, Al!
        'role',
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi data.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Hak Akses Filament Admin Panel
     */
    public function canAccessPanel(Panel $panel): bool
    {
        // Hanya user dengan role 'admin' yang bisa masuk ke /admin
        return $this->role === 'admin';
    }
}