@extends('layouts.admin')

@section('title', 'Admin Berita - Berita')

@section('content')
    <div class="sidebar d-flex flex-column p-3">
        <h4 class="text-center mb-4 fw-bold">Portal Berita</h4>
        <nav class="nav nav-pills flex-column">
            <a class="nav-link" href="{{ route('admin.index') }}">Home</a>
            <a class="nav-link" href="{{ route('admin.kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ route('admin.tag') }}">Tag</a>
            <a class="nav-link active" href="#">Berita</a>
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

        <div>
            <a href="{{ route('beritas.create') }}" class="btn btn-primary mt-5 mb-3 ms-3">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded table-responsive" style="max-height: 60%; overflow-y: auto;">
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr class="text-center">
                            <th scope="col">JUDUL</th>
                            <th scope="col">ISI</th>
                            <th scope="col">GAMBAR</th>
                            <th scope="col">KATEGORI</th>
                            <th scope="col">TAG</th>
                            <th scope="col">PENULIS</th>
                            <th scope="col">TGL PEMBUATAN</th>
                            <th scope="col" style="width: 20%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($beritas as $berita)
                        <tr class="text-center">
                            <td>{{ \Illuminate\Support\Str::limit($berita->judul, 10) }}</td>
                            <td style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->isi), 10) }}
                            </td>
                            <td>
                                @if($berita->gambar)
                                <img src="{{ asset('storage/beritas/' . $berita->gambar) }}" alt="{{ $berita->judul }}" class="img-thumbnail" style="max-width: 100px;">
                                @else
                                <span>-</span>
                                @endif
                            </td>
                            <td><span class="badge bg-success">{{ $berita->kategori->kategori ?? '-' }}</span></td>
                            <td>
                                @if($berita->tags->count())
                                @foreach($berita->tags as $tag)
                                <span class="badge bg-primary">{{ $tag->tag }}</span>
                                @endforeach
                                @else
                                <span>-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $berita->user->name ?? 'Anonim' }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $berita->created_at->format('d-m-Y H:i') }}</span>
                            </td>
                            <td>
                                <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('beritas.destroy', $berita->id) }}" method="POST" style="display:inline-block">
                                    <a href="{{ route('beritas.show', $berita->id) }}" class="btn btn-sm btn-dark mb-1">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('beritas.edit', $berita->id) }}" class="btn btn-sm btn-warning mb-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="alert alert-danger text-center">
                                    Data Berita belum ada.
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="flex justify-content-center mt-4">
                    {{ $beritas->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>

    @endsection