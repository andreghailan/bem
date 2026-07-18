<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgramKerjaRequest;
use App\Models\ProgramKerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminProkerController extends Controller
{
    public function index(): View
    {
        $items = ProgramKerja::query()->orderBy('urutan')->latest('id')->paginate(15);
        return view('dashboard.bem.program-kerja.index', compact('items'));
    }

    public function create(): View
    {
        return view('dashboard.bem.program-kerja.create');
    }

    public function store(ProgramKerjaRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('bem/proker', 'public');
        }

        ProgramKerja::create($data);

        return redirect()->route('dashboard.program-kerja.index')->with('success', 'Program kerja berhasil ditambahkan.');
    }

    public function edit(ProgramKerja $program_kerja): View
    {
        return view('dashboard.bem.program-kerja.edit', ['item' => $program_kerja]);
    }

    public function update(ProgramKerjaRequest $request, ProgramKerja $program_kerja): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($program_kerja->gambar) {
                Storage::disk('public')->delete($program_kerja->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('bem/proker', 'public');
        }

        $program_kerja->update($data);

        return redirect()->route('dashboard.program-kerja.index')->with('success', 'Program kerja berhasil diperbarui.');
    }

    public function destroy(ProgramKerja $program_kerja): RedirectResponse
    {
        if ($program_kerja->gambar) {
            Storage::disk('public')->delete($program_kerja->gambar);
        }
        $program_kerja->delete();

        return redirect()->route('dashboard.program-kerja.index')->with('success', 'Program kerja berhasil dihapus.');
    }
}
