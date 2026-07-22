<?php

namespace App\Filament\Resources\Bookings\Pages;

use App\Filament\Resources\Bookings\BookingResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

// 1. Import model notifikasi Laravel

class EditBooking extends EditRecord
{
    protected static string $resource = BookingResource::class;

    protected function resolveRecord(int|string $key): Model
    {
        $parts = explode('-', $key);
        $id = end($parts);

        return parent::resolveRecord($id);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * Mengubah judul halaman "Edit 23" secara dinamins menjadi nama pelanggan asli
     */
    public function getTitle(): string
    {
        $record = $this->getRecord();

        // Jika Tipenya Walk-In, ambil dari teks input customer_name_manual
        if ($record->type === 'walk in') {
            return 'Detail Booking: '.($record->customer_name_manual ?? 'Walk-In');
        }

        // Jika Tipenya Booking Web, ambil nama dari akun user yang terelasi
        return 'Detail Booking: '.($record->user?->name ?? 'Akun Web');
    }

    /**
     * Hook setelah data disimpan untuk mengelola notifikasi admin/kasir.
     */
    protected function afterSave(): void
    {
        $booking = $this->getRecord();

        // 2. Hapus notifikasi yang sudah ada untuk booking ini (jika ada)
        // Ini akan otomatis menghapus notifikasi jika status berubah dari 'confirmed' ke status lain,
        // sekaligus mencegah duplikasi jika admin mengedit data lain saat statusnya tetap 'confirmed'.
        DatabaseNotification::where('data->viewData->booking_id', $booking->id)->delete();

        // 3. Buat notifikasi baru hanya jika statusnya 'confirmed'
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
