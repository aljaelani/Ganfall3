<?php

namespace App\Filament\Widgets;

use App\Models\WebVisitor;
use Filament\Forms\Components\DatePicker;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class VisitorListWidget extends BaseWidget
{
    use InteractsWithPageFilters;

    // Mengatur lebar widget agar memakan setengah layar di sebelah grafik omset
    protected int|string|array $columnSpan = 2;

    protected static ?int $sort = 5;

    protected static ?string $heading = 'Aktivitas IP Pengunjung';

    public function table(Table $table): Table
    {
        return $table
            ->query(function () {
                $startDate = $this->filters['startDate'] ?? null;
                $endDate = $this->filters['endDate'] ?? null;

                // Mengelompokkan berdasarkan IP dan mengambil data terbaru + total kliknya
                return WebVisitor::query()
                    ->selectRaw('MAX(id) as id, ip_address, MAX(user_agent) as user_agent, COUNT(*) as total_hits, MAX(created_at) as created_at')
                    ->when($startDate, fn ($q) => $q->where('visited_date', '>=', $startDate))
                    ->when($endDate, fn ($q) => $q->where('visited_date', '<=', $endDate))
                    ->groupBy('ip_address')
                    ->orderBy('created_at', 'desc');
            })
            ->columns([
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Pelanggan')
                    ->icon('heroicon-m-user')
                    ->iconColor('info'),

                Tables\Columns\TextColumn::make('user_agent')
                    ->label('Perangkat')
                    ->formatStateUsing(function ($state) {
                        if (str_contains($state, 'Mobile')) {
                            return '📱 Smartphone';
                        } elseif (str_contains($state, 'Windows')) {
                            return '💻 Laptop / PC';
                        } elseif (str_contains($state, 'Macintosh')) {
                            return '💻 Mac / Apple';
                        }

                        return '🌐 Browser';
                    })
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('total_hits')
                    ->label('Total Masuk Web')
                    ->badge()
                    ->color('success')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Kunjungan Terakhir')
                    ->dateTime('H:i')
                    ->description(fn ($record) => $record->created_at->diffForHumans())
                    ->alignEnd(),
            ])
            ->filters([
                Filter::make('visited_date')
                    ->form([
                        DatePicker::make('visited_date')
                            ->label('Tanggal Kunjungan')
                            ->default(now()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            $data['visited_date'],
                            fn (Builder $query, $date): Builder => $query->where('visited_date', $date),
                        );
                    }),
            ])
            ->paginated([4])
            ->defaultPaginationPageOption(4);
    }
}
