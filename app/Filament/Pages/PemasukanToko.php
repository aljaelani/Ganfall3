<?php

namespace App\Filament\Pages;

use App\Models\Booking;
use Carbon\Carbon;
use Filament\Pages\Page;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Widgets\PemasukanTokoOverview;

class PemasukanToko extends Page implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected string $view = 'filament.pages.pemasukan-toko';

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-arrow-trending-up';
    }

    public function getTitle(): string|\Illuminate\Contracts\Support\Htmlable
    {
        return 'Pemasukan Toko';
    }

    public static function getNavigationGroup(): ?string
    {
        return 'Pembukuan';
    }

    public static function getNavigationSort(): ?int
    {
        return 1;
    }

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'start_date' => Carbon::now()->startOfMonth()->format('Y-m-d'),
            'end_date' => Carbon::now()->format('Y-m-d'),
            'type' => null,
        ]);
    }

    public function form($form)
    {
        return $form
            ->schema([
                DatePicker::make('start_date')
                    ->label('Dari Tanggal')
                    ->native(false)
                    ->reactive(),
                DatePicker::make('end_date')
                    ->label('Sampai Tanggal')
                    ->native(false)
                    ->reactive(),
                Select::make('type')
                    ->label('Tipe Reservasi')
                    ->options([
                        'walk in' => 'Walk-In (Datang Langsung)',
                        'booking web' => 'Booking Web',
                    ])
                    ->placeholder('Semua Tipe')
                    ->reactive(),
            ])
            ->columns(3)
            ->statePath('data');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            PemasukanTokoOverview::class,
        ];
    }

    // MEMBUAT TABEL RESMI FILAMENT (Anti Acak-acakan)
    public function table(Table $table): Table
    {
        return $table
            // Kita ambil datanya lewat properti $this->data yang dijamin selalu terbaca oleh Livewire
            ->query(function () {
                $filterData = $this->data;
                
                $query = Booking::where('payment_status', 'paid');

                if (!empty($filterData['start_date'])) {
                    $query->where('booking_date', '>=', $filterData['start_date']);
                }
                if (!empty($filterData['end_date'])) {
                    $query->where('booking_date', '<=', $filterData['end_date']);
                }
                if (!empty($filterData['type'])) {
                    $query->where('type', $filterData['type']);
                }

                return $query->orderBy('booking_date', 'desc');
            })
            ->columns([
                TextColumn::make('booking_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'walk in' => 'gray',
                        'booking web' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('customer_name_manual')
                    ->label('Customer')
                    ->default('(Walk-In)')
                    ->searchable(),
                TextColumn::make('total_price')
                    ->label('Total Harga')
                    ->money('IDR', locale: 'id')
                    ->alignment('right')
                    ->summarize(\Filament\Tables\Columns\Summarizers\Sum::make()
                        ->label('Total Pendapatan')
                        ->money('IDR', locale: 'id')
                    ),
            ])
            ->emptyStateHeading('Tidak ada data transaksi ditemukan');
    }
}