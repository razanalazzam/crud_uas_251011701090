@extends('layouts.app')

@section('title', 'Kelana©afe — Sajian Manis Nusantara')

@section('content')
<section class="hero-section" style="background-image: url('{{ file_exists(public_path('images/hero-kelana.jpg')) ? asset('images/hero-kelana.jpg') : 'https://images.unsplash.com/photo-1551024601-bec78aea704b?auto=format&fit=crop&w=1600&q=80' }}');">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content py-5">
            <div class="hero-kicker">Dari Dapur Nusantara ke Meja Kamu</div>
            <h1 class="hero-title">Setiap Suapan Membawa Cerita dari Tempat yang Jauh</h1>
            <p class="mb-4 text-white-50" style="max-width: 520px;">Berhenti sejenak dari riuh kota. Nikmati kurasi dessert khas daerah Indonesia—dari hangatnya serabi Solo hingga dinginnya pisang ijo Makassar.</p>
            <a href="{{ route('menu') }}" class="btn btn-pill btn-hero-white">Lihat Peta Rasa</a>
        </div>
    </div>
</section>

<section class="py-5 my-3">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <div class="text-uppercase small text-muted-warm" style="letter-spacing: 0.16em;">Kurasi Hari Ini</div>
                <h2 class="font-serif h1 mb-0">Sajian yang Paling Dirindukan</h2>
            </div>
            <a href="{{ route('menu') }}" class="btn btn-pill btn-outline-warm btn-sm">Semua Menu</a>
        </div>

        <div class="row row-cols-2 row-cols-lg-4 g-3 g-md-4">
            @foreach ($featured as $item)
                <div class="col">
                    <a href="{{ route('menu.detail', $item->id_dessert) }}" class="text-decoration-none text-reset">
                        <div class="kelana-card d-flex flex-column">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_dessert }}" class="kelana-thumb mb-3">
                            <div class="small text-muted-warm mb-1">{{ $item->kategori }}</div>
                            <h3 class="font-serif h5 mb-1">{{ $item->nama_dessert }}</h3>
                            <p class="small text-muted-warm mb-3 flex-grow-1">{{ \Illuminate\Support\Str::limit($item->deskripsi ?? $item->komposisi, 65) }}</p>
                            <div class="kelana-price">{{ $item->harga_format }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection