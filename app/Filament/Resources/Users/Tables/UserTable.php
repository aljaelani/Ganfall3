<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UserTable
{
    public static function make(Table $table): Table
    {
        return $table
            ->query(function () {
                $status = request()->input('tableFilters.booking_status.value');

                return User::query()
                    ->where('role', '!=', 'admin')
                    ->withMax('bookings', 'booking_date')
                    ->withCount([
                        'bookings' => function ($q) use ($status) {
                            $q->when($status, fn ($q) => $q->where('status', $status));
                        },
                        'bookings as cancelled_bookings_count' => function ($q) {
                            $q->where('status', 'cancelled');
                        },
                    ]);
            })
            ->columns([
                TextColumn::make('name')->label('Nama Customer')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('phone_number')->label('No. HP')->searchable()->default('-'),
                TextColumn::make('created_at')->label('Tgl. Register')->dateTime('d M Y')->sortable(),
                TextColumn::make('bookings_max_booking_date')
                    ->label('Booking Terakhir')
                    ->date('d M Y')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('bookings_count')
                    ->label('Total Booking')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('cancelled_bookings_count')
                    ->label('Total Booking Cancel')
                    ->badge()
                    ->color('danger')
                    ->alignCenter()
                    ->sortable(),
                IconColumn::make('is_locked')
                    ->label('Status Akses')
                    ->boolean()
                    ->trueIcon('heroicon-o-lock-closed')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success'),
            ])
            ->filters([
                SelectFilter::make('booking_status')
                    ->label('Filter Status Booking')
                    ->options([
                        'completed' => 'Selesai (Completed)',
                        'cancelled' => 'Batal (Cancelled)',
                        'pending' => 'Menunggu (Pending)',
                    ])
                    ->placeholder('Semua Status'),
            ])
            ->actions([
                EditAction::make()->modalWidth('md'),
                DeleteAction::make(),
            ]);
    }
}
