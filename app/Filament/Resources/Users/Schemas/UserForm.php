<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class UserForm
{
    public static function make(): array
    {
        return [
            TextInput::make('name')
                ->label('Nama Customer')
                ->disabled(),
            TextInput::make('email')
                ->label('Email')
                ->disabled(),
            Toggle::make('is_locked')
                ->label('Lock Akun (Blokir Booking)')
                ->onColor('danger')
                ->offColor('success')
                ->required(),
        ];
    }
}
