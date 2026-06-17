<?php

use function Livewire\Volt\state;
use function Livewire\Volt\rules;
use function Livewire\Volt\layout;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

layout('layouts.app'); 

state([
    'email' => '',
    'is_verified' => false, // Status untuk menandakan email cocok
    'password' => '',       // Input password baru dari user
    'password_confirmation' => '' // Input konfirmasi password baru
]);

// Fungsi pertama: Validasi apakah email terdaftar di database
$verifyEmail = function () {
    $this->validate([
        'email' => 'required|email'
    ]);

    $user = User::where('email', $this->email)->first();

    if ($user) {
        $this->is_verified = true;
        session()->forget('error');
        session()->flash('status', 'Email terverifikasi! Silakan masukkan password baru kamu di bawah.');
    } else {
        $this->is_verified = false;
        session()->flash('error', 'Alamat email tidak ditemukan.');
    }
};

// Fungsi kedua: Menyimpan password baru yang diketik sendiri oleh customer
$updatePassword = function () {
    $this->validate([
        'password' => 'required|min:6|confirmed', // Minimal 6 karakter & cocok dengan konfirmasi
    ], [
        'password.required' => 'Password baru wajib diisi.',
        'password.min' => 'Password minimal harus 6 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.'
    ]);

    $user = User::where('email', $this->email)->first();

    if ($user) {
        // Update password baru pilihan customer ke database
        $user->update([
            'password' => Hash::make($this->password)
        ]);

        session()->flash('status', 'Password berhasil diperbarui. Silakan login menggunakan password baru kamu.');
        
        // Reset form kembali ke awal
        $this->reset(['email', 'is_verified', 'password', 'password_confirmation']);
    } else {
        session()->flash('error', 'Terjadi kesalahan sistem, silakan coba lagi.');
    }
};

?>

<div class="min-h-screen bg-[#0B132B] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
            Reset Password Custom
        </h2>
        <p class="mt-2 text-center text-sm text-slate-400">
            Verifikasi email kamu lalu ketik sendiri password baru yang kamu inginkan.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-[#1C2541] py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-slate-700">
            
            @if (session()->has('status'))
                <div class="mb-4 bg-emerald-500/10 border border-emerald-500 text-emerald-400 p-3 rounded-lg text-sm font-medium">
                    {{ session('status') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 bg-red-500/10 border border-red-500 text-red-500 p-3 rounded-lg text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            {{-- TAHAP 1: FORM INPUT EMAIL (Disembunyikan/dikunci kalau sudah terverifikasi) --}}
            @if (!$is_verified)
                <form wire:submit.prevent="verifyEmail" class="space-y-6">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-300">
                            Masukkan Alamat Email Kamu
                        </label>
                        <div class="mt-1">
                            <input wire:model="email" id="email" type="email" required placeholder="nama@email.com"
                                class="appearance-none block w-full px-3 py-2 border border-slate-600 rounded-md shadow-sm placeholder-slate-500 bg-[#0B132B] text-white focus:outline-none focus:ring-2 focus:ring-[#FF5A09] focus:border-transparent sm:text-sm">
                        </div>
                        @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <button type="submit" 
                            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-[#FF5A09] hover:bg-[#d84906] focus:outline-none focus:ring-2 focus:ring-[#FF5A09] transition duration-150 ease-in-out">
                            <span wire:loading.remove wire:target="verifyEmail">Cek Email</span>
                            <span wire:loading wire:target="verifyEmail" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memeriksa...
                            </span>
                        </button>
                    </div>
                </form>
            @else
                {{-- TAHAP 2: FORM KETIK PASSWORD BARU (Muncul hanya jika email sudah terverifikasi) --}}
                <form wire:submit.prevent="updatePassword" class="space-y-5 animate-fade-in">
                    <div>
                        <label class="block text-sm font-medium text-slate-400">
                            Email Terverifikasi
                        </label>
                        <input type="text" disabled value="{{ $email }}" class="mt-1 block w-full px-3 py-2 rounded-md bg-[#0B132B]/50 border border-slate-700 text-slate-400 sm:text-sm cursor-not-allowed">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-300">
                            Password Baru Pilihanmu
                        </label>
                        <div class="mt-1">
                            <input wire:model="password" id="password" type="password" required placeholder="Minimal 6 karakter"
                                class="appearance-none block w-full px-3 py-2 border border-slate-600 rounded-md shadow-sm placeholder-slate-500 bg-[#0B132B] text-white focus:outline-none focus:ring-2 focus:ring-[#FF5A09] focus:border-transparent sm:text-sm">
                        </div>
                        @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-300">
                            Ulangi Password Baru
                        </label>
                        <div class="mt-1">
                            <input wire:model="password_confirmation" id="password_confirmation" type="password" required placeholder="Ketik ulang password baru"
                                class="appearance-none block w-full px-3 py-2 border border-slate-600 rounded-md shadow-sm placeholder-slate-500 bg-[#0B132B] text-white focus:outline-none focus:ring-2 focus:ring-[#FF5A09] focus:border-transparent sm:text-sm">
                        </div>
                    </div>

                    <div class="pt-2 flex gap-3">
                        <button type="button" wire:click="$set('is_verified', false)"
                            class="w-1/3 flex justify-center py-2 px-4 border border-slate-600 rounded-md text-sm font-semibold text-slate-300 hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" 
                            class="w-2/3 flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-[#FF5A09] hover:bg-[#d84906] focus:outline-none focus:ring-2 focus:ring-[#FF5A09] transition duration-150 ease-in-out">
                            <span wire:loading.remove wire:target="updatePassword">Simpan Password</span>
                            <span wire:loading wire:target="updatePassword" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Menyimpan...
                            </span>
                        </button>
                    </div>
                </form>
            @endif

            <div class="mt-6 text-center border-t border-slate-700/50 pt-4">
                <a href="{{ route('login') }}" wire:navigate class="text-xs font-semibold text-slate-400 hover:text-white transition">
                    ← Kembali ke Halaman Login
                </a>
            </div>

        </div>
    </div>
</div>