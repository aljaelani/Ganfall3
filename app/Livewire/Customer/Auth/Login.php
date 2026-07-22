<?php

namespace App\Livewire\Customer\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    public $email;

    public $password;

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $this->email)->first();

        if ($user && $user->is_locked) {
            session()->flash('error', 'Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');

            return;
        }

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            if ($user) {
                $user->update(['failed_attempts' => 0]);
            }
            session()->regenerate();

            return redirect()->intended('/');
        }

        if ($user) {
            $user->increment('failed_attempts');
            if ($user->failed_attempts >= 3) {
                $user->update(['is_locked' => true]);
                session()->flash('error', 'Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');

                return;
            }
        }

        session()->flash('error', 'Email atau password salah!');
    }

    public function render()
    {
        // 🔥 PERBAIKAN: Pastikan layout() tidak pakai 's', dan jalurnya pas dengan foldermu
        return view('components.customer.auth.login')->layout('components.layouts.app');
    }
}
