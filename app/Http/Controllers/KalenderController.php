<?php

namespace App\Http\Controllers;

use App\Http\Requests\KalenderKegiatanRequest;
use App\Models\KalenderKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KalenderController extends Controller
{
    public function index(): View
    {
        $items = KalenderKegiatan::query()->orderByDesc('tanggal_mulai')->paginate(20);
        return view('dashboard.bem.kalender.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.kalender.create');
    }

    public function store(KalenderKegiatanRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        KalenderKegiatan::create($data);

        return redirect()->route('dashboard.kalender.index')->with('success', 'Event kalender berhasil ditambahkan.');
    }

    public function edit(KalenderKegiatan $kalender): View
    {
        return view('dashboard.bem.kalender.edit', ['item' => $kalender]);
    }

    public function update(KalenderKegiatanRequest $request, KalenderKegiatan $kalender): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        $kalender->update($data);

        return redirect()->route('dashboard.kalender.index')->with('success', 'Event kalender berhasil diperbarui.');
    }

    public function destroy(KalenderKegiatan $kalender): RedirectResponse
    {
        $kalender->delete();

        return redirect()->route('dashboard.kalender.index')->with('success', 'Event kalender berhasil dihapus.');
    }
}
