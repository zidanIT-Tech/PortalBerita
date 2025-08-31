@extends('layouts.admin')

@section('title', 'Admin Berita - Tag')

@section('content')

<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4 fw-bold">Portal Berita</h4>
    <nav class="nav nav-pills flex-column">
        <a class="nav-link" href="{{ route('admin.index') }}">Home</a>
        <a class="nav-link" href="{{ route('admin.kategori') }}">Kategori</a>
        <a class="nav-link active" href="#">Tag</a>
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
    <div>
        <button class="btn btn-primary mt-5 mb-3 ms-3" data-bs-toggle="modal" data-bs-target="#createTag"><i class="fas fa-plus"></i> Tambah</button>
    </div>

    <div class="card border-0 shadow-sm rounded table-responsive table-responsive-vertical" style="max-height: 60%; overflow-y: auto;">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr class="text-center">
                        <th scope="col">TAG</th>
                        <th scope="col" style="width: 20%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tags as $tag)
                    <tr class="text-center">
                        <td>
                            <span class="badge bg-primary">{{ $tag->tag }}</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal" data-bs-target="#editTag{{ $tag->id }}"><i class="fas fa-edit"></i></button>
                            <form onsubmit="return confirm('Apakah Anda Yakin ?');" action="{{ route('tag.destroy', $tag->id) }}" method="POST" style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editTag{{ $tag->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('tags.update', $tag->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Tag</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="text" name="tag" class="form-control" value="{{ $tag->tag }}" required>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @empty
                    <tr>
                        <td colspan="2">
                            <div class="alert alert-danger text-center">
                                Data Tag belum ada.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex justify-content-center mt-4">
                {{ $tags->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createTag" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('tag.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tag</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="tag" class="form-control" placeholder="Masukkan Tag" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
