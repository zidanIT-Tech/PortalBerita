<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;

class KategoriController extends Controller
{
    public function kategori(): View
    {
        $kategoris = Kategori::orderby('id')->paginate(8)->withQueryString();

        return view('admin.kategori', compact('kategoris'));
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
            'kategori'        => 'required|string|max:255',
        ]);
        
        Kategori::create([
            'kategori'        => $request->kategori,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil ditambahkan');
    }

    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $request->validate([
            'kategori' => 'required|string|max:255',
        ]);

        $kategori->update([
            'kategori' => $request->kategori,
        ]);

        return redirect()->route('admin.kategori')->with('success', 'Kategori berhasil diperbarui');
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}