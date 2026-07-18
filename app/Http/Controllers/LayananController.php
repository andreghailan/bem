<?php

namespace App\Http\Controllers;

use App\Http\Requests\LayananRequest;
use App\Models\Layanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LayananController extends Controller
{
    public function index(): View
    {
        $items = Layanan::query()->orderBy('urutan')->paginate(20);
        return view('dashboard.bem.layanan.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.layanan.create');
    }

    public function store(LayananRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        Layanan::create($data);

        return redirect()->route('dashboard.layanan.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan): View
    {
        return view('dashboard.bem.layanan.edit', ['item' => $layanan]);
    }

    public function update(LayananRequest $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $layanan->update($data);

        return redirect()->route('dashboard.layanan.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan): RedirectResponse
    {
        $layanan->delete();

        return redirect()->route('dashboard.layanan.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
