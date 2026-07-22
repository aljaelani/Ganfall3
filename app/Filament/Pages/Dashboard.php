<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class Dashboard extends BaseDashboard
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Filter Periode Dashboard')
                ->schema([
                    DatePicker::make('startDate')
                        ->label('Dari Tanggal')
                        ->default(now())
                        ->native(false),
                    DatePicker::make('endDate')
                        ->label('Sampai Tanggal')
                        ->default(now())
                        ->native(false),
                ])
                ->columns(2)
                ->columnSpan('full'),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make($this->getColumns())
                    ->schema(fn (): array => [
                        $this->getFiltersFormContentComponent()
                            ->columnSpan(1),
                        ...$this->getWidgetsSchemaComponents($this->getWidgets()),
                    ]),
            ]);
    }
}
