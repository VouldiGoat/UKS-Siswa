@extends('layouts.app')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<!-- Statistik -->
<div class="dashboard-grid">

    <div class="card stat-card">
        <p>Total Siswa</p>
        <h2>{{ $totalSiswa }}</h2>
        <span>Siswa terdaftar</span>
    </div>

    <div class="card stat-card">
        <p>Total Obat</p>
        <h2>{{ $totalObat }}</h2>
        <span>Jenis obat tersedia</span>
    </div>

    <div class="card stat-card">
        <p>Total Kunjungan</p>
        <h2>{{ $totalKunjungan }}</h2>
        <span>Seluruh kunjungan UKS</span>
    </div>

    <div class="card stat-card">
        <p>Kunjungan Hari Ini</p>
        <h2>{{ $kunjunganHariIni }}</h2>
        <span>Kunjungan hari ini</span>
    </div>

</div>


<!-- Riwayat Kunjungan -->
<div class="card">

    <h3>Riwayat Kunjungan Terbaru</h3>

    <p class="description">
        Lima data kunjungan terakhir siswa ke UKS.
    </p>

    <div class="table-container">

        <table class="table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Obat</th>
                    <th>Keluhan</th>
                    <th>Jumlah Obat</th>
                    <th>Tanggal Kunjungan</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($kunjunganTerbaru as $kunjungan)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $kunjungan->siswa?->nama ?? '-' }}
                        </td>

                        <td>
                            {{ $kunjungan->obat?->nama_obat ?? '-' }}
                        </td>

                        <td>{{ $kunjungan->keluhan }}</td>

                        <td>{{ $kunjungan->jumlah_obat }}</td>

                        <td>
                            {{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" style="text-align: center;">
                            Belum ada data kunjungan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <br>

    <a href="{{ route('kunjungan.index') }}" class="btn btn-primary">
        Lihat Semua Kunjungan
    </a>

</div>

@endsection
