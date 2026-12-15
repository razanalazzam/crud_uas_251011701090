@extends('layouts.app')

@section('title', 'Peta Rasa Nusantara — Kelana©afe')

@section('content')
<section class="pt-5 pb-3">
    <div class="container">
        <div class="text-uppercase small text-muted-warm" style="letter-spacing: 0.16em;">Peta Rasa Kelana</div>
        <h1 class="font-serif display-5 mb-2">Pilih Suasana Hatimu Hari Ini</h1>
        <p class="text-muted-warm mb-0" style="max-width: 560px;">Mulai dari yang dingin menyegarkan, kue panggang berempah, puding gula aren yang lembut, sampai gorengan madu selagi hangat.</p>
    </div>
</section>

<div class="filter-bar-sticky">
    <div class="container">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('menu') }}" class="btn btn-pill btn-sm {{ empty($kategori) ? 'btn-terracotta' : 'btn-outline-warm' }}">Semua</a>
            @foreach ($daftarKategori as $kat)
                <a href="{{ route('menu', ['kategori' => $kat]) }}" class="btn btn-pill btn-sm {{ $kategori === $kat ? 'btn-terracotta' : 'btn-outline-warm' }}">{{ $kat }}</a>
            @endforeach
        </div>
    </div>
</div>

<section class="py-5">
    <div class="container">
        @if ($desserts->isEmpty())
            <div class="kelana-surface p-5 text-center text-muted-warm">
                Menu pada kategori ini sedang istirahat. Silakan jelajahi kategori lainnya.
            </div>
        @else
            <div class="row row-cols-2 row-cols-lg-4 g-3 g-md-4">
                @foreach ($desserts as $item)
                    <div class="col">
                        <a href="{{ route('menu.detail', $item->id_dessert) }}" class="text-decoration-none text-reset">
                            <div class="kelana-card d-flex flex-column">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_dessert }}" class="kelana-thumb mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="small text-muted-warm">{{ $item->kategori }}</span>
                                    @if ($item->asal_daerah)
                                        <span class="small text-muted-warm">{{ $item->asal_daerah }}</span>
                                    @endif
                                </div>
                                <h2 class="font-serif h5 mb-1">{{ $item->nama_dessert }}</h2>
                                <p class="small text-muted-warm mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? $item->komposisi, 68) }}</p>
                                <div class="kelana-price">{{ $item->harga_format }}</div>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection