<?php

namespace App\Filament\Resources\Expenses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select; // Pastikan kelas Select sudah diimpor di sini
use Filament\Schemas\Schema;

class ExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Pengeluaran')
                    ->required(),
                    
                TextInput::make('amount')
                    ->label('Jumlah (Rp)')
                    ->required()
                    ->numeric()
                    ->prefix('Rp'),
                    
                DatePicker::make('expense_date')
                    ->label('Tanggal Pengeluaran')
                    ->required()
                    ->native(false), // Menggunakan datepicker elegan bawaan Filament
                    
                // PERBAIKAN: Mengubah TextInput menjadi Select dropdown mewah
                Select::make('category')
                    ->label('Kategori Pengeluaran')
                    ->options([
                        'operasional' => 'Operasional',
                        'biaya pokok' => 'Biaya Pokok',
                    ])
                    ->required() // Diwajibkan isi agar data keuangan toko rapi dan konsisten
                    ->native(false), // Dropdown mengikuti desain tema Filament
                    
                Textarea::make('notes')
                    ->label('Catatan Keterangan')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }
}