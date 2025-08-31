<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\User;
use App\Models\Tag;

class PublicController extends Controller
{
    public function indexPublic(Request $request): View
    {
        $query = Berita::with('kategori', 'tags', 'user');

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('tag_id', $request->tag);
            });
        }

        $beritaTerbaru = (clone $query)->latest()->take(5)->get();

        $beritaLainnya = (clone $query)->whereNotIn('id', $beritaTerbaru->pluck('id'))->orderBy('created_at')->paginate(6)->withQueryString();

        $kategoris = Kategori::orderBy('kategori')->get();
        $selectedKategori = $request->kategori;
        $tags = Tag::orderBy('tag')->get();
        $selectedTag = $request->tag;

        return view('public.index', compact('beritaTerbaru','beritaLainnya','kategoris','selectedKategori','tags','selectedTag'));
    }

    public function show(Berita $berita): View
    {
        $users = User::latest()->get();
        return view('public.show', compact('berita', 'users'));
    }

    public function kontak(): View
    {
        return view('public.kontak');
    }
}
