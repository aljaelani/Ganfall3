<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\Expense;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class KeuanganOverview extends BaseWidget
{
    protected ?string $pollingInterval = '5s';

    protected function getStats(): array
    {
        // 1. Hitung Real-time Data
        $totalOmset = Booking::where('payment_status', 'paid')->sum('total_price');
        $totalPengeluaran = Expense::sum('amount');
        $labaBersih = $totalOmset - $totalPengeluaran;

        return [
            Stat::make('Total Omset ', 'Rp ' . number_format($totalOmset, 0, ',', '.'))
                ->description('Total dari semua transaksi berstatus PAID')
                ->descriptionIcon('heroicon-m-arrow-trending-up', IconPosition::Before)
                ->color('success')
                // Menambahkan dummy trend grafik naik untuk omset (warna hijau)
                ->chart([10, 15, 20, 25, 22, 30, $totalOmset ? 35 : 0]),

            Stat::make('Total Pengeluaran Toko', 'Rp ' . number_format($totalPengeluaran, 0, ',', '.'))
                ->description('Total semua operasional / biaya pokok')
                ->descriptionIcon('heroicon-m-arrow-trending-down', IconPosition::Before)
                ->color('danger')
                // Menambahkan dummy trend grafik fluktuasi pengeluaran (warna merah)
                ->chart([5, 8, 12, 7, 10, 4, $totalPengeluaran ? 5 : 0]),

            Stat::make('Keuntungan Bersih (Net Profit)', 'Rp ' . number_format($labaBersih, 0, ',', '.'))
                ->description($labaBersih >= 0 ? 'Kondisi Keuangan: UNTUNG' : 'Kondisi Keuangan: BONCOS/MINUS')
                // Grafik laba mengikuti kondisi, jika untung grafik naik, jika rugi grafik turun
                ->color($labaBersih >= 0 ? 'success' : 'danger')
                ->chart($labaBersih >= 0 ? [5, 10, 15, 20, 18, 25, 30] : [30, 25, 20, 10, 5, 0, -5]),
        ];
    }
}