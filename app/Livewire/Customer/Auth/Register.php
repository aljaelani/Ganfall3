<?php

namespace App\Livewire\Customer\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Register extends Component
{
    // Properti input data form register
    public $name = '';

    public $email = '';

    public $phone_number = '';

    public $password = '';

    public $password_confirmation = '';

    /**
     * Rules Validasi Form
     */
    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone_number' => ['required', 'string', 'min:10', 'max:15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    /**
     * Proses Pendaftaran Akun Baru
     */
    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'password' => Hash::make($this->password),
            'role' => 'customer',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->intended(route('home', absolute: false));
    }

    /**
     * 🛠️ UPDATE DI SINI: Render inline mengarah ke file Blade Component-mu
     */
    /**
     * Merender Tampilan Component
     */
    public function render()
    {
        // Biarkan Livewire mendeteksi layout bawaan secara otomatis
        return view('components.customer.auth.register');
    }
}
