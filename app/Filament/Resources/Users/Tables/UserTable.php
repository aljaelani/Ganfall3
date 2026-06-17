<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
// PERBAIKAN UTAMA: Menggunakan namespace induk Actions terpadu milik Filament v3 terbaru
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;

class UserTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Customer')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                IconColumn::make('is_locked')
                    ->label('Status Akses')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
            ])
            ->actions([
                EditAction::make()->modalWidth('md'),
                DeleteAction::make(),
            ]);
    }
}