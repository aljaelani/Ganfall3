<x-filament-panels::page>
    {{-- BAGIAN FILTER --}}
    <x-filament::card>
        <div class="px-2 py-1">
            <h3 class="text-base font-semibold leading-6 text-gray-950 dark:text-white mb-4">Filter Custom Pemasukan</h3>
            <form class="space-y-4">
                {{ $this->form }}
            </form>
        </div>
    </x-filament::card>

    {{-- BAGIAN TABEL --}}
    <div class="space-y-2">
        {{ $this->table }}
    </div>
</x-filament-panels::page>