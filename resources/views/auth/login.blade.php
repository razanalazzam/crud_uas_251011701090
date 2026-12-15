@extends('layouts.app')

@section('title', 'Masuk Pengelola — Kelana©afe')

@section('content')
<section class="py-5 my-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="kelana-surface p-4 p-md-5">
                    <div class="text-center mb-4">
                        <div class="text-uppercase small text-muted-warm mb-1" style="letter-spacing: 0.16em;">Dapur Kelana</div>
                        <h1 class="font-serif h2 mb-1">Selamat Datang Kembali</h1>
                        <p class="small text-muted-warm mb-0">Masuk untuk merawat daftar menu dan cerita rasa hari ini.</p>
                    </div>

                    <form action="{{ route('login.attempt') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="username" class="form-label small text-muted-warm">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label small text-muted-warm">Password</label>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-pill btn-terracotta w-100">Masuk ke Dapur</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection