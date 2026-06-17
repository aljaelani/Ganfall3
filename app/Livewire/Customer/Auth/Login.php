<?php

namespace App\Livewire\Customer\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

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

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) {
            session()->regenerate();
            return redirect()->intended('/');
        }

        session()->flash('error', 'Email atau password salah!');
    }

   public function render()
    {
        // 🔥 PERBAIKAN: Pastikan layout() tidak pakai 's', dan jalurnya pas dengan foldermu
        return view('components.customer.auth.login')->layout('components.layouts.app');
    }
}