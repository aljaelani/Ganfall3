<?php

namespace App\Filament\Resources\DokuWithdrawals\Pages;

use App\Filament\Resources\DokuWithdrawals\DokuWithdrawalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDokuWithdrawal extends EditRecord
{
    protected static string $resource = DokuWithdrawalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
