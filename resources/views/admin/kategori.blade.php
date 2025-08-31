@extends('layouts.admin')

@section('title', 'Admin Berita - Kategori')

@section('content')
<div class="sidebar d-flex flex-column p-3">
    <h4 class="text-center mb-4 fw-bold">Portal Berita</h4>
    <nav class="nav nav-pills flex-column">
        <a class="nav-link" href="{{ route('admin.index') }}">Home</a>
        <a class="nav-link active" href="#">Kategori</a>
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
                <button type="submit" class="btn btn-outline-danger btn-sm"
                    onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</button>
            </form>
        </div>
    </nav>

    <div>
        <button class="btn btn-primary mt-5 mb-3 ms-3" data-bs-toggle="modal" data-bs-target="#createKategoriModal">
            <i class="fas fa-plus"></i> Tambah
        </button>
    </div>
    <div class="card border-0 shadow-sm rounded table-responsive table-responsive-vertical"
        style="max-height: 60%; overflow-y: auto;">
        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr class="text-center">
                        <th scope="col">KATEGORI</th>
                        <th scope="col" style="width: 20%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kategoris as $kategori)
                    <tr class="text-center">
                        <td>
                            <span class="badge bg-success">{{ $kategori->kategori }}</span>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-warning mb-1" data-bs-toggle="modal"
                                data-bs-target="#editKategoriModal{{ $kategori->id }}">
                                <i class="fas fa-edit"></i>
                            </button>

                            <div class="modal fade" id="editKategoriModal{{ $kategori->id }}" tabindex="-1"
                                aria-labelledby="editKategoriModalLabel{{ $kategori->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('kategoris.update', $kategori->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title"
                                                    id="editKategoriModalLabel{{ $kategori->id }}">Edit Kategori
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <input type="text" name="kategori"
                                                        class="form-control"
                                                        value="{{ $kategori->kategori }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-warning">Update</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <form onsubmit="return confirm('Apakah Anda Yakin ?');"
                                action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                                style="display:inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger mb-1"><i
                                        class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2">
                            <div class="alert alert-danger text-center">
                                Data Kategori belum ada.
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="flex justify-content-center mt-4">
                {{ $kategoris->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="createKategoriModal" tabindex="-1" aria-labelledby="createKategoriModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createKategoriModalLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <input type="text" name="kategori" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endsection