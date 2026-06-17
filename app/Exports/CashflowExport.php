<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class CashflowExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    private $rowCount = 0;

    public function collection()
    {
        $bookings = DB::table('bookings')
            ->leftJoin('users', 'bookings.user_id', '=', 'users.id')
            ->select(
                'bookings.booking_date as tanggal',
                DB::raw("CONCAT('Pemasukan: Cukur Rambut - ', COALESCE(users.name, bookings.customer_name_manual)) as keterangan"),
                DB::raw("'Masuk' as jenis"),
                'bookings.total_price as nominal'
            )
            ->whereIn('bookings.status', ['confirmed', 'process', 'completed']);

        $expenses = DB::table('expenses')
            ->select(
                'expenses.expense_date as tanggal', 
                DB::raw("CONCAT('Pengeluaran: ', expenses.name, ' (', COALESCE(expenses.notes, '-'), ')') as keterangan"), 
                DB::raw("'Keluar' as jenis"),
                'expenses.amount as nominal' 
            );

        $data = $bookings->unionAll($expenses)->orderBy('tanggal', 'desc')->get();
        $this->rowCount = $data->count();

        return $data;
    }

    public function headings(): array
    {
        return [
            'TANGGAL',
            'KETERANGAN TRANSAKSI',
            'JENIS ARUS KAS',
            'NOMINAL'
        ];
    }

    public function map($row): array
    {
        return [
            date('d M Y', strtotime($row->tanggal)),
            $row->keterangan,
            $row->jenis,
            (int) $row->nominal 
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $this->rowCount + 1; 
        $totalRow = $lastRow + 1;       

        // 1. Desain Title Header (Baris 1)
        $sheet->getStyle('A1:D1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
                'name' => 'Segoe UI'
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E293B'], // Slate Gelap Premium
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension('1')->setRowHeight(28);

        // 2. Desain Baris Data (Baris 2 sampai Akhir)
        $sheet->getStyle("A2:D{$lastRow}")->applyFromArray([
            'font' => ['name' => 'Segoe UI', 'size' => 10],
            'borders' => [
                'inside' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'E2E8F0'],
                ],
            ],
        ]);

        // Efek Zebra Striping & Pewarnaan Indikator Status Kas (👑 SUDAH DIPERBAIKI)
        for ($i = 2; $i <= $lastRow; $i++) {
            $sheet->getRowDimension($i)->setRowHeight(20);
            
            // Background selang-seling abu-abu tipis
            if ($i % 2 === 0) {
                $sheet->getStyle("A{$i}:D{$i}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
            }
            
            // Kunci Perbaikan: Memakai applyFromArray global agar parsing Hex Color dibaca valid oleh library
            $jenisValue = $sheet->getCell("C{$i}")->getValue();
            if ($jenisValue === 'Masuk') {
                $sheet->getStyle("C{$i}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => '16A34A']] // Hijau Sukses
                ]);
            } else {
                $sheet->getStyle("C{$i}")->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'DC2626']] // Merah Pengeluaran
                ]);
            }
        }

        // Penataan posisi teks
        $sheet->getStyle("A2:A{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("C2:C{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // 3. Format Rupiah Akuntansi
        $sheet->getStyle("D2:D{$totalRow}")
            ->getNumberFormat()
            ->setFormatCode('_-* "Rp" #,##0_-;\-* "Rp" #,##0_-;_-* "Rp" "-"_-;_-@_-');

        // 4. Baris Akumulasi TOTAL
        $sheet->mergeCells("A{$totalRow}:C{$totalRow}");
        $sheet->setCellValue("A{$totalRow}", 'TOTAL SALDO KAS');
        
        // Rumus LIVE hitung otomatis kas masuk dikurangi keluar
        $sheet->setCellValue("D{$totalRow}", "=SUMIF(C2:C{$lastRow},\"=Masuk\",D2:D{$lastRow})-SUMIF(C2:C{$lastRow},\"=Keluar\",D2:D{$lastRow})");

        $sheet->getStyle("A{$totalRow}:D{$totalRow}")->applyFromArray([
            'font' => ['bold' => true, 'name' => 'Segoe UI', 'size' => 11],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'F1F5F9'],
            ],
            'borders' => [
                'top' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '94A3B8']],
                'bottom' => ['borderStyle' => Border::BORDER_DOUBLE, 'color' => ['rgb' => '475569']],
            ],
        ]);
        $sheet->getStyle("A{$totalRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        $sheet->getRowDimension($totalRow)->setRowHeight(26);

        return [];
    }
}