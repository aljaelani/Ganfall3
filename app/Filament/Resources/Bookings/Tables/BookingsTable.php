<?php

namespace App\Filament\Resources\Bookings\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class BookingTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID Booking')
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('Customer')
                    ->state(function (\Illuminate\Database\Eloquent\Model $record) {
                        return $record->type === 'walk in' 
                            ? $record->customer_name_manual . ' (Walk-In)' 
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

                // SEKARANG TAMBAH: Kolom Status Bayar di baris tabel list
                TextColumn::make('payment_status')
                    ->label('Status Bayar')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger', // Merah mencolok menandakan belum kasir terima duitnya
                        'paid' => 'success',  // Hijau adem menandakan duit aman di laci kasir
                        default => 'gray',
                    }),
            ])
            ->filters([
                //
            ]);
    }
}