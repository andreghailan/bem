<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminArtikelRequest;
use App\Models\Artikel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminArtikelController extends Controller
{
    public function index(): View
    {
        $items = Artikel::query()->orderByDesc('published_at')->orderByDesc('id')->paginate(15);
        return view('dashboard.bem.artikel.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.artikel.create');
    }

    public function store(AdminArtikelRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? now()) : null;

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')->store('bem/artikel', 'public');
        }

        Artikel::create($data);

        return redirect()->route('dashboard.artikel-admin.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel_admin): View
    {
        return view('dashboard.bem.artikel.edit', ['item' => $artikel_admin]);
    }

    public function update(AdminArtikelRequest $request, Artikel $artikel_admin): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $data['published_at'] = $data['is_published'] ? ($data['published_at'] ?? ($artikel_admin->published_at ?? now())) : null;

        if ($request->hasFile('gambar_cover')) {
            if ($artikel_admin->gambar_cover) {
                Storage::disk('public')->delete($artikel_admin->gambar_cover);
            }
            $data['gambar_cover'] = $request->file('gambar_cover')->store('bem/artikel', 'public');
        }

        $artikel_admin->update($data);

        return redirect()->route('dashboard.artikel-admin.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel_admin): RedirectResponse
    {
        if ($artikel_admin->gambar_cover) {
            Storage::disk('public')->delete($artikel_admin->gambar_cover);
        }
        $artikel_admin->delete();

        return redirect()->route('dashboard.artikel-admin.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
