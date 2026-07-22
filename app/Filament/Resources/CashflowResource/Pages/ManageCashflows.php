<?php

namespace App\Filament\Resources\CashflowResource\Pages;

use App\Exports\CashflowExport;
use App\Filament\Resources\CashflowResource;
use Filament\Actions\Action;
use Filament\Resources\Pages\ManageRecords;
use Maatwebsite\Excel\Facades\Excel;

class ManageCashflows extends ManageRecords
{
    protected static string $resource = CashflowResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadExcel')
                ->label('Download Spreadsheet')
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    // 1. Ambil data filter yang sedang aktif dari parameter request URL browser (bisa tableFilters atau filters)
                    $urlFilters = request()->query('tableFilters') ?? request()->query('filters') ?? [];

                    $dariTanggal = $urlFilters['periode_tanggal']['dari_tanggal'] ?? null;
                    $sampaiTanggal = $urlFilters['periode_tanggal']['sampai_tanggal'] ?? null;

                    // 2. Jika di URL kosong, coba ambil fallback dari state internal Livewire page
                    if (! $dariTanggal && ! $sampaiTanggal) {
                        $livewireFilters = method_exists($this, 'getTableFilterState')
                            ? ($this->getTableFilterState('periode_tanggal') ?? [])
                            : ($this->tableFilters['periode_tanggal'] ?? []);
                        $dariTanggal = $livewireFilters['dari_tanggal'] ?? null;
                        $sampaiTanggal = $livewireFilters['sampai_tanggal'] ?? null;
                    }

                    // 3. Panggil query gabungan asli
                    $query = CashflowResource::getEloquentQuery();

                    // 4. Paksa potong query database agar sama persis dengan rentang tanggal di layar
                    if ($dariTanggal) {
                        $query->where('tanggal', '>=', $dariTanggal);
                    }
                    if ($sampaiTanggal) {
                        $query->where('tanggal', '<=', $sampaiTanggal);
                    }

                    // 5. Eksekusi penarikan data yang sudah steril
                    $records = $query->get();

                    // 6. Download file Excel
                    return Excel::download(
                        new CashflowExport($records),
                        'Laporan Cashflow Ganfall'.date('Y-m-d_His').'.xlsx'
                    );
                }),
        ];
    }
}
