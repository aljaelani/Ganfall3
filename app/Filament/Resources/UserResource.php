<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Schemas\UserForm;
use App\Filament\Resources\Users\Tables\UserTable;
use App\Models\User;
use Filament\Resources\Resource;
use Filament\Schemas\Schema; // PERBAIKAN UTAMA: Menggunakan induk skema baru Filament
use Filament\Tables\Table;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    public static function getNavigationIcon(): ?string
    {
        return 'heroicon-o-users';
    }

    public static function getNavigationLabel(): string
    {
        return 'Kelola Customer';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Customer';
    }

    // PERBAIKAN: Menyesuaikan parameter tipe data sesuai dengan Filament v3 edisi terbaru
    public static function form(Schema $schema): Schema
    {
        return $schema->components(UserForm::make());
    }

    public static function table(Table $table): Table
    {
        return UserTable::make($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
        ];
    }
}
