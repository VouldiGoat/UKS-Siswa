@extends('layouts.app')

@section('title', 'Data Kunjungan')
@section('heading', 'Data Kunjungan UKS')

@section('content')


<div class="toolbar">

    <form action="{{ route('kunjungan.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama siswa atau keluhan..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">
            Cari
        </button>
    </form>

    <div class="toolbar-actions">
        <a href="{{ route('export.kunjungan.pdf') }}" class="btn btn-pdf">
            Export PDF
        </a>

        <a href="{{ route('export.kunjungan.excel') }}" class="btn btn-excel">
            Export Excel
        </a>

        <a href="{{ route('kunjungan.create') }}" class="btn">
            + Tambah Kunjungan
        </a>
    </div>

</div>


<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Obat</th>
                    <th>Jumlah Obat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $kunjungans->firstItem() + $loop->index }}</td>
                        <td>{{ $kunjungan->siswa?->nama ?? '-' }}</td>
                        <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td>{{ $kunjungan->keluhan }}</td>
                        <td>{{ $kunjungan->obat?->nama_obat ?? '-' }}</td>
                        <td>
                            {{ $kunjungan->jumlah_obat }}
                            {{ $kunjungan->obat?->satuan ?? '' }}
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('kunjungan.edit', $kunjungan->id) }}"
                                   class="btn">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('kunjungan.destroy', $kunjungan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kunjungan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center;">
                            Belum ada data kunjungan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $kunjungans->links() }}
</div>

@endsection