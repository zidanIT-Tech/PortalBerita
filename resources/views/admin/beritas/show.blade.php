<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $berita->judul }} - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-light">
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

    <div class="mt-4">
        <a href="{{ route('admin.berita') }}" class="btn btn-outline-secondary">← Kembali ke Berita</a>
    </div>
    </div>
    </div>
    </div>
</body>

</html>