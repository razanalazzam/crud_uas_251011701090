@extends('layouts.admin')

@section('title', 'Tambah Dessert — Kelana©afe')

@section('content')
<div class="mb-4">
    <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-outline-warm btn-sm">← Kembali</a>
</div>

<div class="kelana-surface p-4 p-md-5" style="max-width: 760px;">
    <h1 class="font-serif h2 mb-4">Tambah Menu Dessert</h1>

    <form action="{{ route('desserts.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-8">
                <label for="nama_dessert" class="form-label small text-muted-warm">Nama Dessert</label>
                <input type="text" id="nama_dessert" name="nama_dessert" value="{{ old('nama_dessert') }}" class="form-control @error('nama_dessert') is-invalid @enderror">
                @error('nama_dessert')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="kategori" class="form-label small text-muted-warm">Kategori</label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    <option value="">-- Pilih --</option>
                    @foreach (['Kue', 'Es', 'Puding', 'Gorengan'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="harga" class="form-label small text-muted-warm">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga') }}" class="form-control @error('harga') is-invalid @enderror" placeholder="32000">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="asal_daerah" class="form-label small text-muted-warm">Asal Daerah (Opsional)</label>
                <input type="text" id="asal_daerah" name="asal_daerah" value="{{ old('asal_daerah') }}" class="form-control @error('asal_daerah') is-invalid @enderror" placeholder="Contoh: Makassar">
                @error('asal_daerah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="komposisi" class="form-label small text-muted-warm">Komposisi (pisahkan dengan koma)</label>
                <textarea id="komposisi" name="komposisi" rows="2" class="form-control @error('komposisi') is-invalid @enderror" placeholder="Pisang raja, santan, daun pandan, sirup cocopandan">{{ old('komposisi') }}</textarea>
                @error('komposisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="deskripsi" class="form-label small text-muted-warm">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="gambar" class="form-label small text-muted-warm">Foto Dessert (JPG/PNG/WEBP, maks 2 MB)</label>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-pill btn-terracotta">Simpan Menu</button>
            <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-outline-warm">Batal</a>
        </div>
    </form>
</div>
@endsection