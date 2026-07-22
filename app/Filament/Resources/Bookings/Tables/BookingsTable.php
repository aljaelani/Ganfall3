<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // 1. MENGUBAH ID MENJADI KODE TRANSAKSI (MASKING)
                TextColumn::make('id')
                    ->label('ID Booking')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(function ($record) {
                        // Mengambil tanggal booking pelanggan
                        $dateFormatted = date('Ymd', strtotime($record->booking_date));

                        // Hasil Pola: GF-20260629-0023
                        return 'GF-'.$dateFormatted.'-'.str_pad($record->id, 4, '0', STR_PAD_LEFT);
                    }),

                TextColumn::make('customer_name')
                    ->label('Customer')
                    ->state(function (Model $record) {
                        return $record->type === 'walk in'
                            ? $record->customer_name_manual.' (Walk-In)'
                            : $record->user?->name;
                    })
                    ->searchable(['customer_name_manual']),

                TextColumn::make('barber.name')
                    ->label('Barber')
                    ->sortable(),

                TextColumn::make('booking_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('start_time')
                    ->label('Jam Mulai')
                    ->time('H:i'),

                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'walk in' => 'gray',
                        'booking web' => 'info',
                        default => 'gray',
                    }),

                TextColumn::make('status')
                    ->label('Status Pengerjaan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'confirmed' => 'info',
                        'process' => 'primary',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'paid' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                // Filter Dropdown untuk Cek Hari Ini & Minggu Ini
                SelectFilter::make('periode_booking')
                    ->label('Rentang Waktu')
                    ->options([
                        'today' => 'Hari Ini',
                        'this_week' => 'Minggu Ini',
                    ])
                    ->default('today')
                    ->query(function (Builder $query, array $data) {
                        if ($data['value'] === 'today') {
                            return $query->whereDate('booking_date', Carbon::today());
                        }

                        if ($data['value'] === 'this_week') {
                            return $query->whereBetween('booking_date', [
                                Carbon::now()->startOfWeek(),
                                Carbon::now()->endOfWeek(),
                            ]);
                        }

                        return $query;
                    }),
            ]);
    }
}
