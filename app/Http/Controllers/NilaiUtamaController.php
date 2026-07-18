<?php

namespace App\Http\Controllers;

use App\Http\Requests\NilaiUtamaRequest;
use App\Models\NilaiUtama;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NilaiUtamaController extends Controller
{
    public function index(): View
    {
        $items = NilaiUtama::query()->orderBy('urutan')->paginate(20);
        return view('dashboard.bem.nilai-utama.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.nilai-utama.create');
    }

    public function store(NilaiUtamaRequest $request): RedirectResponse
    {
        NilaiUtama::create($request->validated());
        return redirect()->route('dashboard.nilai-utama.index')->with('success', 'Nilai utama berhasil ditambahkan.');
    }

    public function edit(NilaiUtama $nilai_utama): View
    {
        return view('dashboard.bem.nilai-utama.edit', ['item' => $nilai_utama]);
    }

    public function update(NilaiUtamaRequest $request, NilaiUtama $nilai_utama): RedirectResponse
    {
        $nilai_utama->update($request->validated());
        return redirect()->route('dashboard.nilai-utama.index')->with('success', 'Nilai utama berhasil diperbarui.');
    }

    public function destroy(NilaiUtama $nilai_utama): RedirectResponse
    {
        $nilai_utama->delete();
        return redirect()->route('dashboard.nilai-utama.index')->with('success', 'Nilai utama berhasil dihapus.');
    }
}
