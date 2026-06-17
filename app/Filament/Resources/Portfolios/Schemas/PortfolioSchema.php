<?php

namespace App\Filament\Resources\Portfolios\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;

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