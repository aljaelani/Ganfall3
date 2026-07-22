<?php

namespace App\Filament\Resources\Portfolios;

use App\Filament\Resources\Portfolios\Pages\ManagePortfolios;
use App\Filament\Resources\Portfolios\Schemas\PortfolioSchema;
use App\Filament\Resources\Portfolios\Tables\PortfolioTable;
use App\Models\Portfolio;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static ?string $navigationLabel = 'Portofolio';

    protected static ?string $slug = 'portfolios';

    // Dipastikan pas dengan aturan strict type template barbershop kamu
    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-camera';

    public static function form(Schema $schema): Schema
    {
        return PortfolioSchema::make($schema);
    }

    public static function table(Table $table): Table
    {
        return PortfolioTable::make($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePortfolios::route('/'),
        ];
    }
}
