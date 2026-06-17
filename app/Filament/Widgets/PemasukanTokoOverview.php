<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PemasukanTokoOverview extends BaseWidget
{
    // 🔥 INI KUNCI SAKTINYA, AL! 
    // Menghindari widget ini terdeteksi otomatis dan dipasang di Dashboard utama
    protected static bool $isDiscovered = false;

    protected function getStats(): array
    {
        // Ambil data omset real-time langsung dari database
        $omsetHariIni = Booking::where('payment_status', 'paid')->whereDate('booking_date', Carbon::today())->sum('total_price');
        $omsetBulanIni = Booking::where('payment_status', 'paid')->whereMonth('booking_date', Carbon::now()->month)->whereYear('booking_date', Carbon::now()->year)->sum('total_price');
        $omsetTahunIni = Booking::where('payment_status', 'paid')->whereYear('booking_date', Carbon::now()->year)->sum('total_price');

        return [
            Stat::make('Total Omset Bersih (Hari Ini)', 'Rp ' . number_format($omsetHariIni, 0, ',', '.'))
                ->description('Total dari semua transaksi hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 3, 5, 2, 10, 4, 12]) 
                ->color('success'),

            Stat::make('Total Omset Bersih (Bulan Ini)', 'Rp ' . number_format($omsetBulanIni, 0, ',', '.'))
                ->description('Akumulasi semua transaksi berstatus PAID')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([3, 5, 2, 8, 4, 9, 15])
                ->color('success'),

            Stat::make('Total Omset Bersih (Tahun Ini)', 'Rp ' . number_format($omsetTahunIni, 0, ',', '.'))
                ->description('Kondisi Keuangan: UNTUNG')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([5, 10, 8, 15, 12, 18, 25])
                ->color('success'),
        ];
    }
}