<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('duration')
                    ->numeric()
                    ->sortable()
                    ->suffix(' Menit'),

                TextColumn::make('price')
                    ->money('IDR', locale: 'id') // Otomatis format rupiah (Rp 50.000)
                    ->sortable(),
            ])
            ->filters([
                //
            ]);
        // Sesuai kesepakatan trik sebelumnya, kita kosongkan actions di sini agar aman dari error modular
    }
}
