<?php

namespace App\Filament\Resources\Barbers\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class BarberTable
{
    public static function configure(Table $table): Table
    {
        return $table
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
            ])
            ->filters([
                //
            ]);
            // Kita hapus blok ->actions() dan ->bulkActions() dari sini karena akan ditangani otomatis oleh Page bawaan Filament
    }
}