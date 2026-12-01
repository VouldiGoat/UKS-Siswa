@extends('layouts.app')

@section('title', 'Tambah Obat')
@section('heading', 'Tambah Data Obat')

@section('content')

<div class="card">

    <form action="{{ route('obat.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Obat</label>
            <input
                type="text"
                name="nama_obat"
                class="form-control"
                value="{{ old('nama_obat') }}"
                placeholder="Masukkan nama obat"
                required
            >
            @error('nama_obat')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <input
                type="text"
                name="kategori"
                class="form-control"
                value="{{ old('kategori') }}"
                placeholder="Contoh: Obat Demam"
                required
            >
            @error('kategori')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jumlah Stok</label>
            <input
                type="number"
                name="jumlah_stok"
                class="form-control"
                value="{{ old('jumlah_stok') }}"
                min="0"
                placeholder="Masukkan jumlah stok"
                required
            >
            @error('jumlah_stok')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <input
                type="text"
                name="satuan"
                class="form-control"
                value="{{ old('satuan') }}"
                placeholder="Contoh: tablet atau pcs"
                required
            >
            @error('satuan')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Kadaluarsa</label>
            <input
                type="date"
                name="tanggal_kadaluarsa"
                class="form-control"
                value="{{ old('tanggal_kadaluarsa') }}"
            >
            @error('tanggal_kadaluarsa')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('obat.index') }}" class="btn">
                Kembali
            </a>

            <button type="submit" class="btn">
                Simpan
            </button>
        </div>

    </form>

</div>

@endsection