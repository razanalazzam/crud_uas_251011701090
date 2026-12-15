@extends('layouts.app')

@section('title', $dessert->nama_dessert . ' — Kelana©afe')

@section('content')
<section class="py-5">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('menu') }}" class="btn btn-pill btn-outline-warm btn-sm">← Kembali ke Peta Rasa</a>
        </div>

        <div class="row g-4 g-lg-5 align-items-start">
            <div class="col-md-6">
                <img src="{{ $dessert->gambar_url }}" alt="{{ $dessert->nama_dessert }}" class="kelana-detail-img">
            </div>

            <div class="col-md-6">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="kelana-badge">{{ $dessert->kategori }}</span>
                    @if ($dessert->asal_daerah)
                        <span class="kelana-badge">Asal: {{ $dessert->asal_daerah }}</span>
                    @endif
                </div>

                <h1 class="font-serif display-5 mb-2">{{ $dessert->nama_dessert }}</h1>
                <div class="kelana-price fs-4 mb-4">{{ $dessert->harga_format }}</div>

                @if ($dessert->deskripsi)
                    <p class="text-muted-warm mb-4">{{ $dessert->deskripsi }}</p>
                @endif

                <div class="border-top pt-4" style="border-color: var(--border-warm) !important;">
                    <div class="text-uppercase small text-muted-warm mb-3" style="letter-spacing: 0.14em;">Bahan yang Membentuk Rasa</div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($komposisiTags as $tag)
                            <span class="kelana-badge">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @if ($rekomendasi->isNotEmpty())
            <div class="border-top mt-5 pt-5" style="border-color: var(--border-warm) !important;">
                <h2 class="font-serif h3 mb-4">Temani dengan Sajian Lainnya</h2>
                <div class="row row-cols-2 row-cols-lg-4 g-3 g-md-4">
                    @foreach ($rekomendasi as $rec)
                        <div class="col">
                            <a href="{{ route('menu.detail', $rec->id_dessert) }}" class="text-decoration-none text-reset">
                                <div class="kelana-card d-flex flex-column">
                                    <img src="{{ $rec->gambar_url }}" alt="{{ $rec->nama_dessert }}" class="kelana-thumb mb-3">
                                    <h3 class="font-serif h6 mb-1">{{ $rec->nama_dessert }}</h3>
                                    <div class="kelana-price small">{{ $rec->harga_format }}</div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection