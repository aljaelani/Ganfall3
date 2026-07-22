<?php

namespace App\Filament\Resources\Portfolios\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PortfolioSchema
{
    public static function make(Schema $schema): Schema
    {
        return $schema
            ->schema([
                TextInput::make('title')
                    ->label('Nama / Judul Gaya Rambut')
                    ->placeholder('Contoh: Mullet Haircut, French Crop')
                    ->maxLength(255),

                Textarea::make('description')
                    ->label('Deskripsi Gaya Rambut')
                    ->placeholder('Masukkan penjelasan/keterangan gaya rambut...')
                    ->rows(3),

                FileUpload::make('image')
                    ->label('Foto Portofolio')
                    ->image()
                    ->directory('portfolios')
                    ->disk('public') // FIX UTAMA: Memaksa file masuk ke folder public, bukan private
                    ->required(),
            ])
            ->columns(1);
    }
}
