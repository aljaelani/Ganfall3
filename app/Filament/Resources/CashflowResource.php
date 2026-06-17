<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CashflowResource\Pages;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Enums\FiltersLayout;

class CashflowDummy extends Model {
    protected $table = 'sub_cashflow';
    protected $primaryKey = 'unique_id';
    public $incrementing = false;
    protected $keyType = 'string';
}

class CashflowResource extends Resource
{
    protected static ?string $model = CashflowDummy::class;
    
    protected static ?string $navigationLabel = 'Cashflow';
    protected static ?string $pluralLabel = 'Cashflow';
    
    // Menggunakan string murni untuk menghindari FatalError tipe data di PHP 8.3 / v3
    
    protected static ?int $navigationSort = 3;

    public static function getEloquentQuery(): Builder
    {
        // Query A: Data Pemasukan dari Bookings
        $bookings = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->select(
                'bookings.id as unique_id',
                'bookings.booking_date as tanggal',
                DB::raw("CONCAT('Pemasukan: Cukur Rambut - ', COALESCE(users.name, bookings.customer_name_manual)) as keterangan"),
                DB::raw("'Masuk' as jenis"),
                'bookings.total_price as nominal'
            )
            ->whereIn('bookings.status', ['confirmed', 'process', 'completed']);

        // Query B: Data Pengeluaran dari Expenses
        $expenses = DB::table('expenses')
            ->select(
                'expenses.id as unique_id',
                'expenses.expense_date as tanggal', 
                DB::raw("CONCAT('Pengeluaran: ', expenses.name, ' (', COALESCE(expenses.notes, '-'), ')') as keterangan"), 
                DB::raw("'Keluar' as jenis"),
                'expenses.amount as nominal' 
            );

        $unionSql = $bookings->unionAll($expenses)->toSql();

        return parent::getEloquentQuery()
            ->fromRaw("({$unionSql}) as sub_cashflow")
            ->mergeBindings($bookings)
            ->mergeBindings($expenses);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan Transaksi')
                    ->searchable(query: function ($query, string $search) {
                        $query->whereRaw("keterangan LIKE ?", ["%{$search}%"]);
                    }),

                TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Masuk' => 'success',
                        'Keluar' => 'danger',
                        default => 'gray'
                    }),

                TextColumn::make('nominal')
                    ->label('Nominal')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('periode_tanggal')
                    ->form([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal')
                            ->native(false),
                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when($data['dari_tanggal'], fn (Builder $q, $date) => $q->where('tanggal', '>=', $date))
                            ->when($data['sampai_tanggal'], fn (Builder $q, $date) => $q->where('tanggal', '<=', $date));
                    })
            ])
            ->filtersLayout(FiltersLayout::AboveContent)
            ->filtersFormColumns(2)
            ->headerActions([]) // Kosong, tombol download dipindah ke file Page bawah
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageCashflows::route('/'),
        ];
    }
}