<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;

use App\Exports\SiswaExport;
use App\Exports\ObatExport;
use App\Exports\KunjunganExport;

use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    // =========================
    // EXPORT SISWA
    // =========================

    public function siswaPdf()
    {
        $headings = [
            'ID',
            'Nama Siswa',
            'Kelas',
            'Jurusan',
            'Jenis Kelamin',
            'No. HP',
        ];

        $rows = Siswa::orderBy('nama')->get()->map(function ($siswa) {
            return [
                $siswa->id,
                $siswa->nama,
                $siswa->kelas,
                $siswa->jurusan ?? '-',
                $siswa->jenis_kelamin ?? '-',
                $siswa->no_hp ?? '-',
            ];
        });

        return $this->downloadPdf(
            'Data Siswa UKS',
            $headings,
            $rows,
            'data-siswa.pdf'
        );
    }

    public function siswaExcel()
    {
        return Excel::download(
            new SiswaExport,
            'data-siswa.xlsx'
        );
    }

    // =========================
    // EXPORT OBAT
    // =========================

    public function obatPdf()
    {
        $headings = [
            'ID',
            'Nama Obat',
            'Kategori',
            'Jumlah Stok',
            'Satuan',
            'Tanggal Kadaluarsa',
        ];

        $rows = Obat::orderBy('nama_obat')->get()->map(function ($obat) {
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

        return $this->downloadPdf(
            'Data Obat UKS',
            $headings,
            $rows,
            'data-obat.pdf'
        );
    }

    public function obatExcel()
    {
        return Excel::download(
            new ObatExport,
            'data-obat.xlsx'
        );
    }

    // =========================
    // EXPORT KUNJUNGAN
    // =========================

    public function kunjunganPdf()
    {
        $headings = [
            'ID',
            'Nama Siswa',
            'Tanggal Kunjungan',
            'Keluhan',
            'Nama Obat',
            'Jumlah Obat',
            'Satuan',
        ];

        $rows = Kunjungan::with(['siswa', 'obat'])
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

        return $this->downloadPdf(
            'Data Kunjungan UKS',
            $headings,
            $rows,
            'data-kunjungan.pdf'
        );
    }

    public function kunjunganExcel()
    {
        return Excel::download(
            new KunjunganExport,
            'data-kunjungan.xlsx'
        );
    }

    // =========================
    // TEMPLATE PDF BERSAMA
    // =========================

    private function downloadPdf($title, $headings, $rows, $filename)
    {
        return Pdf::loadView('exports.pdf', [
            'title' => $title,
            'headings' => $headings,
            'rows' => $rows,
        ])
        ->setPaper('a4', 'landscape')
        ->download($filename);
    }
}
