<?php

namespace App\Filament\Resources\DokuWithdrawals\Pages;

use App\Filament\Resources\DokuWithdrawals\DokuWithdrawalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDokuWithdrawals extends ListRecords
{
    protected static string $resource = DokuWithdrawalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
