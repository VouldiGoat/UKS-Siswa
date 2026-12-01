@extends('layouts.app')

@section('title', 'Edit Kunjungan')
@section('heading', 'Edit Data Kunjungan')

@section('content')

<div class="card">

    <form action="{{ route('kunjungan.update', $kunjungan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Siswa</label>

            <select name="siswa_id" class="form-control" required>
                <option value="">-- Pilih Siswa --</option>

                @foreach ($siswas as $siswa)
                    <option
                        value="{{ $siswa->id }}"
                        {{ old('siswa_id', $kunjungan->siswa_id) == $siswa->id ? 'selected' : '' }}
                    >
                        {{ $siswa->nama }} - {{ $siswa->kelas }}
                    </option>
                @endforeach
            </select>

            @error('siswa_id')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Tanggal Kunjungan</label>

            <input
                type="date"
                name="tanggal_kunjungan"
                class="form-control"
                value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan->format('Y-m-d')) }}"
                required
            >

            @error('tanggal_kunjungan')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Keluhan</label>

            <textarea
                name="keluhan"
                class="form-control"
                rows="4"
                required
            >{{ old('keluhan', $kunjungan->keluhan) }}</textarea>

            @error('keluhan')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Obat yang Diberikan</label>

            <select name="obat_id" class="form-control" required>
                <option value="">-- Pilih Obat --</option>

                @foreach ($obats as $obat)
                    <option
                        value="{{ $obat->id }}"
                        {{ old('obat_id', $kunjungan->obat_id) == $obat->id ? 'selected' : '' }}
                    >
                        {{ $obat->nama_obat }}
                        (Stok saat ini: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                    </option>
                @endforeach
            </select>

            @error('obat_id')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Jumlah Obat</label>

            <input
                type="number"
                name="jumlah_obat"
                class="form-control"
                value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}"
                min="1"
                required
            >

            @error('jumlah_obat')
                <small class="error-text">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <a href="{{ route('kunjungan.index') }}" class="btn">
                Kembali
            </a>

            <button type="submit" class="btn">
                Update
            </button>
        </div>

    </form>

</div>

@endsection