<?php

namespace App\Filament\Resources\Portfolios\Pages;

use App\Filament\Resources\Portfolios\PortfolioResource;
use Filament\Actions\CreateAction; // FIX: Lokasi import aksi yang benar
use Filament\Resources\Pages\ManageRecords;

class ManagePortfolios extends ManageRecords
{
    protected static string $resource = PortfolioResource::class;

    protected function getHeaderActions(): array // FIX: Menggunakan getHeaderActions sesuai standar Filament modern
    {
        return [
            CreateAction::make()->modalWidth('md'),
        ];
    }
}
