<?php

namespace App\Livewire\Customer;

use App\Models\Barber;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use Livewire\Component;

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
            'realTestimonials' => Testimonial::with('user')->latest()->take(3)->get(),
        ])->layout('components.layouts.app', [
            'title' => 'Ganfall Barbershop - Cukur Rambut Premium Pria di Salatiga',
            'metaDescription' => 'Ganfall Barbershop Salatiga adalah pilihan terbaik untuk cukur rambut premium pria. Gaya rambut maksimal, perawatan rambut berkualitas, dan pelayanan barberman profesional.',
            'metaKeywords' => 'barbershop, potong rambut pria, cukur rambut, hair salon pria, gaya rambut pria, semir rambut, barbershop terdekat, booking barbershop online, ganfall barbershop, barbershop salatiga',
        ]);
    }
}
