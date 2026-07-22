<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;

class TopCustomersWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    protected int|string|array $columnSpan = 1;

    protected static ?int $sort = 4;

    protected static ?string $heading = 'Pelanggan Paling Banyak Booking (Selesai)';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $startDate = $this->filters['startDate'] ?? null;
                $endDate = $this->filters['endDate'] ?? null;

                return Booking::query()
                    ->selectRaw('MAX(id) as id, user_id, COUNT(*) as total_bookings')
                    ->where('status', 'completed')
                    ->whereNotNull('user_id')
                    ->when($startDate, fn ($q) => $q->where('booking_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->where('booking_date', '<=', $endDate))
                    ->groupBy('user_id')
                    ->orderBy('total_bookings', 'desc');
            })
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Nama Pelanggan')
                    ->icon('heroicon-m-user')
                    ->iconColor('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('user.email')
                    ->label('Email')
                    ->searchable(),

                Tables\Columns\TextColumn::make('total_bookings')
                    ->label('Total Selesai')
                    ->badge()
                    ->color('success')
                    ->alignCenter(),
            ])
            ->paginated([5])
            ->defaultPaginationPageOption(5);
    }
}
