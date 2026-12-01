@extends('layouts.app')

@section('title', 'Edit Obat')
@section('heading', 'Edit Data Obat')

@section('content')

<div class="card">

    <form action="{{ route('obat.update', $obat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Obat</label>
            <input
                type="text"
                name="nama_obat"
                class="form-control"
                value="{{ old('nama_obat', $obat->nama_obat) }}"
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
                value="{{ old('kategori', $obat->kategori) }}"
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
                value="{{ old('jumlah_stok', $obat->jumlah_stok) }}"
                min="0"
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
                value="{{ old('satuan', $obat->satuan) }}"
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
                value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa?->format('Y-m-d')) }}"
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
                Update
            </button>
        </div>

    </form>

</div>

@endsection