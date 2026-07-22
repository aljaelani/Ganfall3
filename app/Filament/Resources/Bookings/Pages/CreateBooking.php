<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;

    protected function afterCreate(): void
    {
        $booking = $this->getRecord();

        if ($booking->status === 'confirmed') {
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                $customerName = $booking->user?->name ?? $booking->customer_name_manual ?? 'Pelanggan';
                $timeFormatted = $booking->start_time ? date('H:i', strtotime($booking->start_time)) : '';

                Notification::make()
                    ->title('Booking Dikonfirmasi Kasir!')
                    ->body("Booking untuk **{$customerName}** pukul {$timeFormatted} telah dikonfirmasi manual oleh kasir.")
                    ->icon('heroicon-o-check-circle')
                    ->iconColor('success')
                    ->color('success')
                    ->viewData(['booking_id' => $booking->id])
                    ->sendToDatabase($admins);
            }
        }
    }
}
