<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;

class TagController extends Controller
{
    public function tag(): View
    {
        $tags = Tag::orderby('id')->paginate(6)->withQueryString();

        return view('admin.tag', compact('tags'));
    }

    /**
     * create
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.tags.create');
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
            'tag' => 'required|string|max:255',
        ]);

        $tag = $request->tag;

        if (substr($tag, 0, 1) !== '#') {
            $tag = '#' . $tag;
        }

        Tag::create([
            'tag' => $tag,
        ]);

        return redirect()->route('admin.tag')->with('success', 'Tag berhasil ditambahkan');
    }

    /**
     * edit
     *
     * @param  mixed $id
     * @return View
     */
    public function edit($id)
    {
        $tag = Tag::findOrFail($id);
        return view('admin.tags.edit', compact('tag'));
    }


    /**
     * update
     *
     * @param  mixed $request
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $request->validate([
            'tag' => 'required|string|max:255',
        ]);

        $updatedTag = $request->tag;

        if (substr($updatedTag, 0, 1) !== '#') {
            $updatedTag = '#' . $updatedTag;
        }

        $tag->update([
            'tag' => $updatedTag,
        ]);

        return redirect()->route('admin.tag')->with('success', 'Tag berhasil diperbarui');
    }

    /**
     * destroy
     *
     * @param  mixed $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $tag = Tag::findOrFail($id);
        $tag->delete();

        return redirect()->route('admin.tag')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
