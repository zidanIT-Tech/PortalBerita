@extends('layouts.public')

@section('title', $berita->judul)

@section('content')

    <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('public.index') }}">Samarinda Info</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-3">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('public.index') }}"><i class="fas fa-home me-2"></i>Home</a>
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

    <div class="container-fluid p-0">
        <div class="p-4">

            <h1 class="fw-bold mb-3">{{ $berita->judul }}</h1>

            <p class="text-muted">
                <i class="fas fa-calendar-alt"></i> {{ $berita->created_at->format('d M Y') }}
                | <i class="fas fa-user"></i> {{ $berita->user->name ?? 'Anonim' }}
                | <span class="badge bg-success">{{ $berita->kategori->kategori ?? '-' }}</span>
            </p>

            <p>
                @if($berita->tags->count())
                <i class="fas fa-tags"></i>
                @foreach($berita->tags as $tag)
                <span class="badge bg-primary">{{ $tag->tag }}</span>
                @endforeach
                @endif
            </p>

            @if($berita->gambar)
            <img src="{{ asset('storage/beritas/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="img-fluid w-100 mb-4" style="max-height:500px; object-fit:cover;">
            @endif

            <article class="fs-5 lh-lg">
                {!! $berita->isi !!}
            </article>
        </div>
    </div>

    @endsection