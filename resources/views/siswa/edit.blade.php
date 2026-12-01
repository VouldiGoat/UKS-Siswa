@extends('layouts.app')

@section('title', 'Edit Siswa')
@section('heading', 'Edit Siswa')

@section('content')

<div class="card">

    <h3>Form Edit Siswa</h3>
    <p class="description">Perbarui informasi siswa.</p>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">

        @csrf
        @method('PUT')

        <!-- Nama -->
        <div class="form-group">
            <label for="nama">Nama Lengkap</label>

            <input
                type="text"
                id="nama"
                name="nama"
                class="form-control"
                value="{{ old('nama', $siswa->nama) }}"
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
                value="{{ old('kelas', $siswa->kelas) }}"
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
                value="{{ old('jurusan', $siswa->jurusan) }}"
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
                    @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Laki-laki')>
                    Laki-laki
                </option>

                <option value="Perempuan"
                    @selected(old('jenis_kelamin', $siswa->jenis_kelamin) == 'Perempuan')>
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
                value="{{ old('no_hp', $siswa->no_hp) }}"
                placeholder="Masukkan nomor HP"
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
                Perbarui Data
            </button>

        </div>

    </form>

</div>

@endsection
