<?php

namespace App\Http\Controllers;

use App\Http\Requests\GaleriRequest;
use App\Models\Galeri;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        $items = Galeri::query()->orderBy('urutan')->latest('tanggal_kegiatan')->paginate(20);
        return view('dashboard.bem.galeri.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.galeri.create');
    }

    public function store(GaleriRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['foto'] = $request->file('foto')->store('bem/galeri', 'public');

        Galeri::create($data);

        return redirect()->route('dashboard.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('dashboard.bem.galeri.edit', ['item' => $galeri]);
    }

    public function update(GaleriRequest $request, Galeri $galeri): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('foto')) {
            if ($galeri->foto) {
                Storage::disk('public')->delete($galeri->foto);
            }
            $data['foto'] = $request->file('foto')->store('bem/galeri', 'public');
        }

        $galeri->update($data);

        return redirect()->route('dashboard.galeri.index')->with('success', 'Data galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        if ($galeri->foto) {
            Storage::disk('public')->delete($galeri->foto);
        }
        $galeri->delete();

        return redirect()->route('dashboard.galeri.index')->with('success', 'Data galeri berhasil dihapus.');
    }
}
