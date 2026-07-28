<div class="min-h-screen bg-[#0B132B] flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        <h2 class="mt-6 text-center text-3xl font-extrabold text-white">
            Masuk ke Akun Kamu
        </h2>
        <p class="mt-2 text-center text-sm text-slate-400">
            Atau
            <a href="{{ route('register') }}" wire:navigate class="font-medium text-[#FF5A09] hover:text-[#d84906] transition">
                daftar akun baru di sini
            </a>
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-[#1C2541] py-8 px-4 shadow sm:rounded-lg sm:px-10 border border-slate-700">
            
            @if (session()->has('error'))
                <div class="mb-4 bg-red-500/10 border border-red-500 text-red-500 p-3 rounded text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-6">
                {{-- INPUT ALAMAT EMAIL --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-300">
                        Alamat Email
                    </label>
                    <div class="mt-1">
                        <input wire:model="email" id="email" type="email" autocomplete="email" required 
                            class="appearance-none block w-full px-3 py-2 border border-slate-600 rounded-md shadow-sm placeholder-slate-400 bg-[#0B132B] text-white focus:outline-none focus:ring-2 focus:ring-[#FF5A09] focus:border-transparent sm:text-sm">
                    </div>
                    @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- INPUT PASSWORD + TAUTAN FORGOT PASSWORD --}}
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label for="password" class="block text-sm font-medium text-slate-300">
                            Password
                        </label>
                        {{-- Tautan Lupa Password Tambahan --}}
                        <a href="{{ route('password.request') }}" wire:navigate class="text-xs font-semibold text-[#FF5A09] hover:text-[#d84906] hover:underline transition">
                            Lupa Password?
                        </a>
                    </div>
                    <div class="mt-1">
                        <input wire:model="password" id="password" type="password" autocomplete="current-password" required 
                            class="appearance-none block w-full px-3 py-2 border border-slate-600 rounded-md shadow-sm placeholder-slate-400 bg-[#0B132B] text-white focus:outline-none focus:ring-2 focus:ring-[#FF5A09] focus:border-transparent sm:text-sm">
                    </div>
                    @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div>
                    <button type="submit" 
                        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-semibold text-white bg-[#FF5A09] hover:bg-[#d84906] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#FF5A09] transition duration-150 ease-in-out">
                        <span wire:loading.remove wire:target="login">Masuk Sekarang</span>
                        <span wire:loading.flex wire:target="login" class="items-center justify-center gap-2">
                            <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Memproses...
                        </span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>