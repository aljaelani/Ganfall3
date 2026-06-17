<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Booking;

class IncomeByMethodChart extends ChartWidget
{
    // PERBAIKAN: Hapus kata 'static' di sini
    protected ?string $heading = 'Pembagian Omset Berdasarkan Metode Pembayaran';
    
    // Untuk urutan sorting, biarkan tetap static karena bawaan Filament memang static
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // 1. Ambil total saldo Cash dari booking yang PAID
        $cashTotal = Booking::where('payment_status', 'paid')
            ->where('payment_method', 'cash')
            ->sum('total_price');

        // 2. Ambil total saldo QRIS Kasir dari booking yang PAID
        $qrisTotal = Booking::where('payment_status', 'paid')
            ->where('payment_method', 'qris')
            ->sum('total_price');

        // 3. Ambil total saldo Midtrans dari booking yang PAID
        $midtransTotal = Booking::where('payment_status', 'paid')
            ->where('payment_method', 'midtrans')
            ->sum('total_price');

        return [
            'datasets' => [
                [
                    'label' => 'Total Saldo (Rp)',
                    'data' => [$cashTotal, $qrisTotal, $midtransTotal],
                    'backgroundColor' => [
                        '#10B981', // Hijau Emerald untuk Cash
                        '#F59E0B', // Amber/Kuning untuk QRIS
                        '#3B82F6', // Biru untuk Midtrans
                    ],
                ],
            ],
            'labels' => [
                'Cash (Tunai) : Rp ' . number_format($cashTotal, 0, ',', '.'),
                'QRIS Kasir : Rp ' . number_format($qrisTotal, 0, ',', '.'),
                'Midtrans (Online) : Rp ' . number_format($midtransTotal, 0, ',', '.'),
            ],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}