<?php

namespace App\Exports;

use App\Models\Kunjungan;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class KunjunganExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    public function collection(): Collection
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->orderBy('tanggal_kunjungan', 'desc')
            ->get()
            ->map(function ($kunjungan) {
                return [
                    $kunjungan->id,
                    $kunjungan->siswa?->nama ?? '-',
                    $kunjungan->tanggal_kunjungan->format('d/m/Y'),
                    $kunjungan->keluhan,
                    $kunjungan->obat?->nama_obat ?? '-',
                    $kunjungan->jumlah_obat,
                    $kunjungan->obat?->satuan ?? '-',
                ];
            });
    }

    public function headings(): array
    {
        return [
            'ID',
            'Nama Siswa',
            'Tanggal Kunjungan',
            'Keluhan',
            'Nama Obat',
            'Jumlah Obat',
            'Satuan',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
