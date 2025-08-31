@extends('layouts.public')

@section('content')

<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Samarinda Info</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#"><i class="fas fa-home me-2"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('public.kontak') }}"><i class="fas fa-phone me-2"></i>Kontak</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}"><i class="fas fa-user me-2"></i>Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h1 class="mb-4">Samarinda Info</h1>
    <div class="mb-4">
        <div class="card-body">
            <div class="mb-3">
                <div class="d-flex gap-2 scroll-horizontal">
                    <a href="{{ route('public.index') }}"
                        class="btn btn-sm {{ request('kategori') ? 'btn-outline-secondary' : 'btn-dark' }}">
                        Semua Kategori
                    </a>
                    @foreach($kategoris as $kategori)
                    <a href="{{ route('public.index', ['kategori' => $kategori->id]) }}"
                        class="btn btn-sm {{ request('kategori') == $kategori->id ? 'btn-dark' : 'btn-outline-secondary' }}">
                        {{ $kategori->kategori }}
                    </a>
                    @endforeach
                </div>
            </div>
            <div class="mb-0">
                <div class="d-flex gap-2 scroll-horizontal">
                    <a href="{{ route('public.index') }}"
                        class="btn btn-sm {{ request('tag') ? 'btn-outline-dark' : 'btn-dark' }}">
                        Semua Tag
                    </a>
                    @foreach($tags as $tag)
                    <a href="{{ route('public.index', ['tag' => $tag->id]) }}"
                        class="btn btn-sm {{ request('tag') == $tag->id ? 'btn-dark' : 'btn-clear-secondary' }}">
                        {{ $tag->tag }}
                    </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="mb-5">
        <h3 class="mb-4">Berita Terbaru</h3>
        @if($beritaTerbaru->count() > 0)
        <div class="overflow-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
            <div class="d-flex gap-3" style="min-width: max-content;">
                @foreach($beritaTerbaru as $berita)
                <div class="card shadow-sm" style="min-width: 300px; max-width: 300px;">
                    <a href="{{ route('public.show', $berita->id) }}" class="text-decoration-none">
                        @if($berita->gambar)
                        <img src="{{ asset('storage/beritas/' . $berita->gambar) }}"
                            class="card-img-top"
                            style="height: 200px; object-fit: cover;"
                            alt="{{ $berita->judul }}">
                        @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                        </div>
                        @endif
                        
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h6 class="card-title text-dark mb-0 fw-bold" style="line-height: 1.3;">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($berita->judul), 15) }}
                                </h6>
                                <small class="text-muted ms-2">{{ $berita->created_at->diffForHumans() }}</small>
                            </div>
                            
                            <p class="card-text text-muted small mb-3" style="line-height: 1.4;">
                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 80) }}
                            </p>
                            
                            <div class="mb-3">
                                @if($berita->kategori)
                                <span class="badge bg-success me-1">
                                    {{ $berita->kategori->kategori }}
                                </span>
                                @endif
                                
                                @if($berita->tags->count())
                                    @foreach($berita->tags->take(2) as $tag)
                                    <span class="badge bg-primary me-1">{{ $tag->tag }}</span>
                                    @endforeach
                                    @if($berita->tags->count() > 2)
                                    <span class="badge bg-secondary">+{{ $berita->tags->count() - 2 }}</span>
                                    @endif
                                @endif
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <i class="fas fa-user text-muted me-2"></i>
                                <small class="text-muted">{{ $berita->user->name ?? 'Anonim' }}</small>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="text-center py-5">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Belum ada berita yang tersedia.
            </div>
        </div>
        @endif
    </div>

    <div class="row mt-3">
        <div class="col-md-8">
            <h3 class="mb-4">Berita Lainnya</h3>
            <div class="row">
                <div class="col-md-8 mb-4">
                    @if($beritaLainnya->count() > 0)
                        @foreach($beritaLainnya as $berita)
                        <a href="{{ route('public.show', $berita->id) }}" class="text-decoration-none">
                            <div class="card shadow-sm mb-3">
                                <div class="row g-0">
                                    <div class="col-4">
                                        @if($berita->gambar)
                                        <img src="{{ asset('storage/beritas/' . $berita->gambar) }}"
                                            class="img-fluid rounded-start h-100"
                                            style="object-fit: cover; height: 100px;"
                                            alt="{{ $berita->judul }}">
                                        @else
                                        <div class="bg-light d-flex align-items-center justify-content-center rounded-start h-100"
                                             style="height: 100px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                        @endif
                                    </div>
                                    <div class="col-8">
                                        <div class="card-body p-3">
                                            <h6 class="card-title text-dark mb-1 fw-bold" style="font-size: 0.9rem; line-height: 1.3;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->judul), 25) }}
                                            </h6>
                                            <p class="card-text text-muted small mb-2" style="font-size: 0.8rem; line-height: 1.3;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 60) }}
                                            </p>
                                            <small class="text-muted">{{ $berita->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                        <div class="d-flex justify-content-center mt-3">
                            {{ $beritaLainnya->links('pagination::bootstrap-5') }}
                        </div>
                    @else
                        <div class="text-center py-3">
                            <small class="text-muted">Tidak ada berita tersedia</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
