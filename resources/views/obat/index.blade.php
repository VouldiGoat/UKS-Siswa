@extends('layouts.app')

@section('title', 'Data Obat')
@section('heading', 'Data Obat')

@section('content')


<div class="toolbar">

    <form action="{{ route('obat.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama atau kategori obat..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">
            Cari
        </button>
    </form>

    <div class="toolbar-actions">
        <a href="{{ route('export.obat.pdf') }}" class="btn btn-pdf">
            Export PDF
        </a>

        <a href="{{ route('export.obat.excel') }}" class="btn btn-excel">
            Export Excel
        </a>

        <a href="{{ route('obat.create') }}" class="btn">
            + Tambah Obat
        </a>
    </div>

</div>


<div class="card">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($obats as $obat)
                    <tr>
                        <td>{{ $obats->firstItem() + $loop->index }}</td>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->kategori }}</td>
                        <td>{{ $obat->jumlah_stok }}</td>
                        <td>{{ $obat->satuan }}</td>
                        <td>
                            {{ $obat->tanggal_kadaluarsa
                                ? $obat->tanggal_kadaluarsa->format('d/m/Y')
                                : '-' }}
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('obat.edit', $obat->id) }}"
                                   class="btn">
                                    Edit
                                </a>

                                <form action="{{ route('obat.destroy', $obat->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus obat ini?')">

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
                            Belum ada data obat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $obats->links() }}
</div>

@endsection