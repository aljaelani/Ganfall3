<?php

namespace App\Filament\Resources\Barbers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class BarberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Barber')
                    ->required()
                    ->maxLength(255),
                    
                FileUpload::make('photo')
                    ->label('Foto Barber')
                    ->image()
                    // PERBAIKAN UTAMA: Mengunci penyimpanan agar wajib masuk ke folder public
                    ->disk('public')
                    ->directory('barbers')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->nullable(),

                Select::make('status')
                    ->label('Status Aktif')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ])
                    ->default('active')
                    ->required(),
            ]);
    }
}