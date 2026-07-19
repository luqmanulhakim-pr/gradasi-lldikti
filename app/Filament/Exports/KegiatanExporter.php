<?php

namespace App\Filament\Exports;

use App\Models\Kegiatan;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class KegiatanExporter extends Exporter
{
    protected static ?string $model = Kegiatan::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('judul'),
            ExportColumn::make('episode.nama')->label('Episode'),
            ExportColumn::make('deskripsi'),
            ExportColumn::make('lokasi'),
            ExportColumn::make('jumlah_pt'),
            ExportColumn::make('jumlah_dpl'),
            ExportColumn::make('jumlah_mahasiswa'),
            ExportColumn::make('jumlah_kecamatan'),
            ExportColumn::make('jumlah_desa'),
            ExportColumn::make('tanggal_mulai'),
            ExportColumn::make('tanggal_selesai'),
            ExportColumn::make('thumbnail'),
            ExportColumn::make('is_active'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Ekspor data kegiatan telah selesai dan ' . Number::format($export->successful_rows) . ' ' . str('baris')->plural($export->successful_rows) . ' berhasil diekspor.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('baris')->plural($failedRowsCount) . ' gagal diekspor.';
        }

        return $body;
    }
}
