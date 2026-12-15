@extends('layouts.admin')

@section('title', 'Edit ' . $dessert->nama_dessert . ' — Kelana©afe')

@section('content')
<div class="mb-4">
    <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-outline-warm btn-sm">← Kembali</a>
</div>

<div class="kelana-surface p-4 p-md-5" style="max-width: 760px;">
    <h1 class="font-serif h2 mb-4">Edit Menu Dessert</h1>

    <form action="{{ route('desserts.update', $dessert->id_dessert) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-8">
                <label for="nama_dessert" class="form-label small text-muted-warm">Nama Dessert</label>
                <input type="text" id="nama_dessert" name="nama_dessert" value="{{ old('nama_dessert', $dessert->nama_dessert) }}" class="form-control @error('nama_dessert') is-invalid @enderror">
                @error('nama_dessert')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="kategori" class="form-label small text-muted-warm">Kategori</label>
                <select id="kategori" name="kategori" class="form-select @error('kategori') is-invalid @enderror">
                    @foreach (['Kue', 'Es', 'Puding', 'Gorengan'] as $kat)
                        <option value="{{ $kat }}" {{ old('kategori', $dessert->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
                @error('kategori')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="harga" class="form-label small text-muted-warm">Harga (Rp)</label>
                <input type="number" id="harga" name="harga" value="{{ old('harga', $dessert->harga) }}" class="form-control @error('harga') is-invalid @enderror">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="asal_daerah" class="form-label small text-muted-warm">Asal Daerah (Opsional)</label>
                <input type="text" id="asal_daerah" name="asal_daerah" value="{{ old('asal_daerah', $dessert->asal_daerah) }}" class="form-control @error('asal_daerah') is-invalid @enderror">
                @error('asal_daerah')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="komposisi" class="form-label small text-muted-warm">Komposisi (pisahkan dengan koma)</label>
                <textarea id="komposisi" name="komposisi" rows="2" class="form-control @error('komposisi') is-invalid @enderror">{{ old('komposisi', $dessert->komposisi) }}</textarea>
                @error('komposisi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="deskripsi" class="form-label small text-muted-warm">Deskripsi Singkat (Opsional)</label>
                <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $dessert->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="gambar" class="form-label small text-muted-warm">Ganti Foto (Opsional, JPG/PNG/WEBP maks 2 MB)</label>
                <div class="mb-2">
                    <img src="{{ $dessert->gambar_url }}" alt="{{ $dessert->nama_dessert }}" style="width: 96px; height: 96px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-warm);">
                </div>
                <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('gambar') is-invalid @enderror">
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-pill btn-terracotta">Perbarui Menu</button>
            <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-outline-warm">Batal</a>
        </div>
    </form>
</div>
@endsection