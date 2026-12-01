@extends('layouts.app')

@section('title', 'Data Siswa')
@section('heading', 'Data Siswa')

@section('content')

<div class="card">

    <div class="toolbar">
        <h3>Daftar Siswa</h3>

        <a href="{{ route('siswa.create') }}" class="btn btn-primary">
            + Tambah Siswa
        </a>
    </div>

    <!-- Pencarian -->
    <form action="{{ route('siswa.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari nama, kelas, atau jurusan..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn btn-primary">
            Cari
        </button>

        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <!-- Tabel Siswa -->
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
                        <td>
                            {{ $siswas->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $siswa->nama }}</td>

                        <td>{{ $siswa->kelas }}</td>

                        <td>{{ $siswa->jurusan ?? '-' }}</td>

                        <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>

                        <td>{{ $siswa->no_hp ?? '-' }}</td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="{{ route('siswa.edit', $siswa->id) }}"
                                    class="btn btn-warning"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('siswa.destroy', $siswa->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus siswa ini?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align: center;">
                            Data siswa belum tersedia.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <!-- Pagination -->
    <div class="pagination">
        {{ $siswas->links() }}
    </div>

</div>

@endsection
