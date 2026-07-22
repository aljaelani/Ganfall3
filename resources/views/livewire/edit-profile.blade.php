<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

new class extends Component {
    // Properti data form
    public string $name = '';
    public string $email = '';
    public string $phone_number = '';
    public string $password = '';
    public string $password_confirmation = '';

    // Mengambil data user yang login saat komponen diakses
    public function mount(): void
    {
        $user = Auth::user();
        if ($user) {
            $this->name = $user->name;
            $this->email = $user->email;
            $this->phone_number = $user->phone_number ?? '';
        }
    }

    // Proses eksekusi pembaruan profil
    public function updateProfile(): void
    {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        // Validasi input data utama
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'phone_number' => ['required', 'string', 'max:15'],
        ], [
            'name.required' => 'Nama lengkap jangan dikosongkan ya, Al!',
            'email.required' => 'Email wajib diisi untuk keperluan akun.',
            'email.unique' => 'Waduh, alamat email ini sudah terdaftar di sistem.',
            'phone_number.required' => 'Nomor WhatsApp wajib aktif untuk menerima notifikasi otomatis!',
        ]);

        // Simpan data dasar ke database
        $user->update($validated);

        // Jika form password baru diisi oleh customer
        if (!empty($this->password)) {
            $this->validate([
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'password.min' => 'Keamanan lemah! Password baru minimal harus 8 karakter.',
                'password.confirmed' => 'Konfirmasi password barumu tidak cocok, coba cek lagi.',
            ]);

            // 💡 SOLUSI UTAMA: Menggunakan bcrypt() global helper untuk menghindari silent error compile
            $user->update([
                'password' => bcrypt($this->password)
            ]);

            $this->reset(['password', 'password_confirmation']);
        }

        // Kirimkan sinyal pemberitahuan sukses
        session()->flash('status', 'Profil gantengmu berhasil diperbarui! 😎💈');
    }
};
?>

<div class="py-12 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-white min-h-screen bg-slate-900">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
            Pengaturan <span class="text-orange-500">Profil</span>
        </h1>
        <p class="mt-2 text-sm text-slate-400">
            Perbarui informasi akunmu secara berkala agar pencatatan reservasi Ganfall Barbershop tetap akurat.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 bg-emerald-950/50 border border-emerald-500/40 text-emerald-400 rounded-xl text-sm font-medium flex items-center gap-2">
            <span>✓</span> {{ session('status') }}
        </div>
    @endif

    <div class="bg-slate-800 border border-slate-700 rounded-2xl shadow-xl p-6 sm:p-8">
        <form wire:submit.prevent="updateProfile" class="space-y-6">
            
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nama Lengkap</label>
                    <input type="text" wire:model="name" 
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-orange-500 text-sm transition duration-200">
                    @error('name') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Alamat Email</label>
                    <input type="email" wire:model="email" 
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-orange-500 text-sm transition duration-200">
                    @error('email') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-300 mb-2">Nomor WhatsApp (Aktif)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 text-sm">
                            +62
                        </div>
                        <input type="text" wire:model="phone_number" placeholder="8123456789"
                            class="w-full bg-slate-900 border border-slate-700 rounded-xl pl-14 pr-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 text-sm transition duration-200">
                    </div>
                    <p class="mt-1 text-xs text-slate-500">Ketik langsung tanpa angka 0 di awal nomor teleponmu (contoh: 895xxx).</p>
                    @error('phone_number') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>

            <hr class="border-slate-700/60 my-6">

            <div class="mb-4">
                <h3 class="text-lg font-bold text-orange-400">Ganti Password</h3>
                <p class="text-xs text-slate-400">Kosongkan saja isian di bawah ini jika kamu tidak berencana mengganti kata sandi lama.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Password Baru</label>
                    <input type="password" wire:model="password" placeholder="Minimal 8 karakter"
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 text-sm transition duration-200">
                    @error('password') <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Konfirmasi Password Baru</label>
                    <input type="password" wire:model="password_confirmation" placeholder="Ulangi kembali sandi baru"
                        class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white placeholder-slate-500 focus:outline-none focus:border-orange-500 text-sm transition duration-200">
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" 
                    class="px-6 py-3 text-sm font-bold rounded-xl text-white bg-orange-600 hover:bg-orange-700 shadow-lg shadow-orange-600/20 transition duration-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>