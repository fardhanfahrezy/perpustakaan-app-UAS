@extends('layouts.app')

@section('title', 'Tambah Buku')
@section('page-title', 'Tambah Buku')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title mb-0">Form Tambah Buku</h3>
        </div>
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="mb-3">
                    <label for="kd_buku" class="form-label">Kode Buku</label>
                    <input type="text" id="kd_buku" name="kd_buku" class="form-control @error('kd_buku') is-invalid @enderror" value="{{ old('kd_buku') }}" maxlength="10" required>
                    @error('kd_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="judul_buku" class="form-label">Judul Buku</label>
                    <input type="text" id="judul_buku" name="judul_buku" class="form-control @error('judul_buku') is-invalid @enderror" value="{{ old('judul_buku') }}" maxlength="150" required>
                    @error('judul_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit" class="form-control @error('tahun_terbit') is-invalid @enderror" value="{{ old('tahun_terbit', date('Y')) }}" min="1901" max="{{ date('Y') + 1 }}" required>
                    @error('tahun_terbit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kd_kategori" class="form-label">Kategori</label>
                    <select id="kd_kategori" name="kd_kategori" class="form-select @error('kd_kategori') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->kd_kategori }}" @selected(old('kd_kategori') === $item->kd_kategori)>
                                {{ $item->kd_kategori }} - {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kd_kategori')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="card-footer d-flex gap-2">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
