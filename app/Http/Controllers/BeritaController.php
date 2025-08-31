<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Berita;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Models\Kategori;
use App\Models\Tag;
use Illuminate\Support\Facades\Auth;

class BeritaController extends Controller
{
    /**
     * index
     *
     * @return void
     */
    public function berita(): View
    {
        $kategoris = Kategori::all();
        $tags = Tag::all();
        $beritas = Berita::orderby('id')->paginate(8)->withQueryString();
        return view('admin.berita', compact('beritas', 'kategoris', 'tags'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        $kategoris = Kategori::all();
        $tags = Tag::all();
        return view('admin.beritas.create', compact('kategoris', 'tags'));
    }

    /**
     * store
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'judul'        => 'required|string|max:255',
            'isi'          => 'required|string',
            'gambar'       => 'required|file|mimes:jpg,jpeg,png|max:20480',
            'kategori_id'  => 'required|string|max:255',
            'tags'         => 'required|array',
            'tags.*'       => 'exists:tags,id',
        ]);

        $gambarName = null;

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambar->storeAs('beritas', $gambar->hashName());
            $gambarName = $gambar->hashName();
        }

        $berita = Berita::create([
            'judul'        => $request->judul,
            'isi'          => $request->isi,
            'gambar'       => $gambarName,
            'kategori_id'  => $request->kategori_id,
            'user_id'      => Auth::id(),
        ]);

        $berita->tags()->attach($request->tags);

        return redirect()->route('admin.berita')->with('success', 'Berita berhasil ditambahkan');
    }


    /**
     * edit
     *
     * @param  mixed $id
     * @return View
     */
    public function edit(Berita $berita): View
    {
        $kategoris = Kategori::all();
        $tags = Tag::all();
        return view('admin.beritas.edit', compact('berita', 'kategoris', 'tags'));
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, Berita $berita): RedirectResponse
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'gambar' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:20480',
            'kategori_id' => 'required|string|max:255',
            'tags'         => 'required|array',
            'tags.*'       => 'exists:tags,id',
        ]);


        if ($request->hasFile('gambar')) {
            Storage::delete('beritas/' . $berita->gambar);

            $gambar = $request->file('gambar');
            $gambar->storeAs('beritas', $gambar->hashName());

            $berita->update([
                'gambar' => $gambar->hashName(),
                'judul' => $request->judul,
                'isi' => $request->isi,
                'kategori_id' => $request->kategori_id,
            ]);
        } else {

            $berita->update([
                'judul' => $request->judul,
                'isi' => $request->isi,
                'kategori_id' => $request->kategori_id,
            ]);
        }
        $berita->tags()->sync($request->tags);

        return redirect()->route('admin.berita')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
     * show
     *
     * @param  mixed $id
     * @return View
     */
    public function show(Berita $berita): View
    {
        return view('admin.beritas.show', compact('berita'));
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $berita = Berita::findOrFail($id);
        Storage::delete('beritas/' . $berita->gambar);
        $berita->delete();

        return redirect()->route('admin.berita')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
