<?php

namespace App\Livewire\Customer;

use Livewire\Component;
use App\Models\Service; 
use App\Models\Barber;  
use App\Models\Portfolio; 

class LandingPage extends Component
{
    public function render()
    {
        // Proteksi Akun: Cek jika user sudah login dan akunnya dalam status di-lock oleh admin Ganfall
        if (auth()->check() && auth()->user()->is_locked) {
            session()->flash('lock_error', 'Akun anda telah di Non Aktif Ganfall Barbershop, Mohon hubungi admin.');
        }

        $services = Service::all();
        $barbers = Barber::all(); 

        return view('components.customer.landing-page', [
            'services' => $services,
            'barbers' => $barbers,
            'portfolios' => Portfolio::latest()->get(), 
        ])->layout('components.layouts.app'); 
    }
}