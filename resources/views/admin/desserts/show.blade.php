@extends('layouts.admin')

@section('title', 'Detail ' . $dessert->nama_dessert . ' — Kelana©afe')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <a href="{{ route('desserts.index') }}" class="btn btn-pill btn-outline-warm btn-sm">← Kembali</a>
    <a href="{{ route('desserts.edit', $dessert->id_dessert) }}" class="btn btn-pill btn-terracotta btn-sm">Edit Menu</a>
</div>

<div class="kelana-surface p-4 p-md-5">
    <div class="row g-4 align-items-start">
        <div class="col-md-5">
            <img src="{{ $dessert->gambar_url }}" alt="{{ $dessert->nama_dessert }}" class="kelana-detail-img">
        </div>
        <div class="col-md-7">
            <div class="d-flex gap-2 mb-3">
                <span class="kelana-badge">ID #{{ $dessert->id_dessert }}</span>
                <span class="kelana-badge">{{ $dessert->kategori }}</span>
                @if ($dessert->asal_daerah)
                    <span class="kelana-badge">{{ $dessert->asal_daerah }}</span>
                @endif
            </div>
            <h1 class="font-serif display-6 mb-2">{{ $dessert->nama_dessert }}</h1>
            <div class="kelana-price fs-4 mb-3">{{ $dessert->harga_format }}</div>

            @if ($dessert->deskripsi)
                <p class="text-muted-warm mb-4">{{ $dessert->deskripsi }}</p>
            @endif

            <div class="text-uppercase small text-muted-warm mb-2" style="letter-spacing: 0.14em;">Komposisi</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($komposisiTags as $tag)
                    <span class="kelana-badge">{{ $tag }}</span>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection