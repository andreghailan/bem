<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnggotaRequest;
use App\Models\Anggota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnggotaController extends Controller
{
    public function index(): View
    {
        $items = Anggota::query()->orderBy('urutan')->paginate(20);
        return view('dashboard.bem.anggota.index', compact('items'));
    }

    public function create(): View
    {
        $departemens = \App\Models\Departemen::orderBy('name')->pluck('name');
        return view('dashboard.bem.anggota.create', compact('departemens'));
    }

    public function store(AnggotaRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('bem/anggota', 'public');
        }

        Anggota::create($data);

        return redirect()->route('dashboard.anggota.index')->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function edit(Anggota $anggota): View
    {
        $departemens = \App\Models\Departemen::orderBy('name')->pluck('name');
        return view('dashboard.bem.anggota.edit', ['item' => $anggota, 'departemens' => $departemens]);
    }

    public function update(AnggotaRequest $request, Anggota $anggota): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }
            $data['foto'] = $request->file('foto')->store('bem/anggota', 'public');
        }

        $anggota->update($data);

        return redirect()->route('dashboard.anggota.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota): RedirectResponse
    {
        if ($anggota->foto) {
            Storage::disk('public')->delete($anggota->foto);
        }
        $anggota->delete();

        return redirect()->route('dashboard.anggota.index')->with('success', 'Data anggota berhasil dihapus.');
    }
}
