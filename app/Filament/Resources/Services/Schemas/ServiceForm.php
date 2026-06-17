<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Contoh: Haircut & Wash'),
                    
                TextInput::make('duration')
                    ->required()
                    ->numeric()
                    ->integer()
                    ->suffix(' Menit') // Memberi keterangan satuan di kanan input
                    ->placeholder('Contoh: 30'),

                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('Rp ') // Memberi simbol mata uang di kiri input
                    ->placeholder('Contoh: 50000'),

                Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull() // Membikin input teks deskripsi memenuhi baris
                    ->placeholder('Jelaskan detail layanan di sini...'),
            ]);
    }
}