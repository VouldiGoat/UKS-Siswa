@extends('layouts.app')

@section('title', 'Tambah Siswa')
@section('heading', 'Tambah Siswa')

@section('content')

<div class="card">

    <h3>Form Tambah Siswa</h3>
    <p class="description">Masukkan data siswa baru.</p>

    <form action="{{ route('siswa.store') }}" method="POST">

        @csrf

        <!-- Nama -->
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>

            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                value="{{ old('nama') }}"
                placeholder="Masukkan nama siswa"
                required
            >

            @error('nama')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <!-- Kelas -->
        <div class="form-group">
            <label for="kelas">Kelas</label>

            <input
                type="text"
                id="kelas"
                name="kelas"
                class="form-control"
                value="{{ old('kelas') }}"
                placeholder="Contoh: XI PPLG 1"
                required
            >

            @error('kelas')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <!-- Jurusan -->
        <div class="form-group">
            <label for="jurusan">Jurusan</label>

            <input
                type="text"
                id="jurusan"
                name="jurusan"
                class="form-control"
                value="{{ old('jurusan') }}"
                placeholder="Contoh: PPLG"
                required
            >

            @error('jurusan')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <!-- Jenis Kelamin -->
        <div class="form-group">
            <label for="jenis_kelamin">Jenis Kelamin</label>

            <select
                name="jenis_kelamin"
                id="jenis_kelamin"
                class="form-control"
                required
            >
                <option value="">Pilih Jenis Kelamin</option>

                <option value="Laki-laki"
                    @selected(old('jenis_kelamin') == 'Laki-laki')>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    @selected(old('jenis_kelamin') == 'Perempuan')>
                    Perempuan
                </option>

            </select>

            @error('jenis_kelamin')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <!-- No HP -->
        <div class="form-group">
            <label for="no_hp">Nomor HP</label>

            <input
                type="text"
                id="no_hp"
                name="no_hp"
                class="form-control"
                value="{{ old('no_hp') }}"
                placeholder="Masukkan nomor HP (opsional)"
            >

            @error('no_hp')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <!-- Tombol -->
        <div class="form-actions">

            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                Simpan Data
            </button>

        </div>

    </form>

</div>

@endsection
