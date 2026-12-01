@extends('layouts.app')

@section('title', 'Data Siswa')
@section('heading', 'Data Siswa')

@section('content')

{{-- Pencarian dan tombol tambah --}}

<div class="toolbar">

    <form action="{{ route('siswa.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama, kelas, atau jurusan..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn">
            Cari
        </button>
    </form>

    <div class="toolbar-actions">
        <a href="{{ route('export.siswa.pdf') }}" class="btn btn-pdf">
            Export PDF
        </a>

        <a href="{{ route('export.siswa.excel') }}" class="btn btn-excel">
            Export Excel
        </a>

        <a href="{{ route('siswa.create') }}" class="btn">
            + Tambah Siswa
        </a>
    </div>

</div>


{{-- Tabel data siswa --}}
<div class="card">

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($siswas as $siswa)
                    <tr>
                        <td>{{ $siswas->firstItem() + $loop->index }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->no_hp ?? '-' }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('siswa.edit', $siswa->id) }}"
                                   class="btn">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('siswa.destroy', $siswa->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus siswa ini?')"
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
                            Belum ada data siswa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $siswas->links() }}

</div>

@endsection
