@extends('layouts.admin')

@section('content')

    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4 fw-bold">Portal Berita</h4>
        <nav class="nav nav-pills flex-column">
            <a class="nav-link active" href="#">Home</a>
            <a class="nav-link" href="{{ route('admin.kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ route('admin.tag') }}">Tag</a>
            <a class="nav-link" href="{{ route('admin.berita') }}">Berita</a>
        </nav>
    </div>

    <div class="content">
        <nav class="navbar navbar-expand navbar-light bg-light shadow-sm">
            <div class="container-fluid">
                <span class="navbar-text ms-auto me-3">
                    Halo, <strong>{{ Illuminate\Support\Facades\Auth::user()->name }}</strong>
                </span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</button>
                </form>
            </div>
        </nav>

 
        <div class="main-content">
            <h2>Dashboard Admin Home</h2>
            <p>Selamat datang di halaman admin Portal Berita.</p>
        </div>
    </div>

    @endsection