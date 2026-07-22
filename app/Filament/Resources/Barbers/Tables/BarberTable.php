<?php

namespace App\Filament\Resources\Barbers\Tables;

use App\Models\Barber;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class BarberTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(function () {
                $requestData = request()->input('tableFilters.booking_date') ?? [];
                $startDate = $requestData['start_date'] ?? null;
                $endDate = $requestData['end_date'] ?? null;

                return Barber::query()->withCount(['bookings' => function ($q) use ($startDate, $endDate) {
                    $q->where('status', 'completed')
                        ->when($startDate, fn ($q) => $q->where('booking_date', '>=', $startDate))
                        ->when($endDate, fn ($q) => $q->where('booking_date', '<=', $endDate));
                }]);
            })
            ->columns([
                ImageColumn::make('photo')
                    ->label('Photo')
                    ->disk('public') // 👈 WAJIB TAMBAHKAN BARIS INI
                    ->circular(), // Biar tampilannya bulat rapi di tabel admin

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        default => 'gray',
                    }),

                TextColumn::make('bookings_count')
                    ->label('Total Mencukur (Selesai)')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->sortable(),
            ])
            ->filters([
                Filter::make('booking_date')
                    ->form([
                        DatePicker::make('start_date')
                            ->label('Dari Tanggal'),
                        DatePicker::make('end_date')
                            ->label('Sampai Tanggal'),
                    ]),
            ]);
        // Kita hapus blok ->actions() dan ->bulkActions() dari sini karena akan ditangani otomatis oleh Page bawaan Filament
    }
}
