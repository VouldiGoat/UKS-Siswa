<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\Obat;
use App\Models\Kunjungan;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah seluruh data
        $totalSiswa = Siswa::count();

        $totalObat = Obat::count();

        $totalKunjungan = Kunjungan::count();

        // Menghitung kunjungan hari ini
        $kunjunganHariIni = Kunjungan::whereDate(
            'tanggal_kunjungan',
            today()
        )->count();

        // Mengambil 5 kunjungan terbaru
        $kunjunganTerbaru = Kunjungan::with([
            'siswa',
            'obat'
        ])
        ->orderBy('tanggal_kunjungan', 'desc')
        ->take(5)
        ->get();

        return view('dashboard.index', compact(
            'totalSiswa',
            'totalObat',
            'totalKunjungan',
            'kunjunganHariIni',
            'kunjunganTerbaru',
        ));
    }
}
