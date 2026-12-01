<?php

namespace App\Exports;

use App\Models\Obat;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ObatExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection(): Collection
    {
        return Obat::orderBy('nama_obat')->get()->map(function ($obat) {
            return [
                $obat->id,
                $obat->nama_obat,
                $obat->kategori,
                $obat->jumlah_stok,
                $obat->satuan,
                $obat->tanggal_kadaluarsa
                    ? $obat->tanggal_kadaluarsa->format('d/m/Y')
                    : '-',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Obat',
            'Kategori',
            'Jumlah Stok',
            'Satuan',
            'Tanggal Kadaluarsa',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
