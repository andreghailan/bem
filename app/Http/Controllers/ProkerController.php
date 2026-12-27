<?php

namespace App\Http\Controllers;

use App\Models\BemSetting;
use App\Models\ProgramKerja;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProkerController extends Controller
{
    public function index(Request $request): View
    {
        $department = $request->query('departemen');
        $search = trim((string) $request->query('q', ''));

        $programKerja = ProgramKerja::query()
            ->when(is_string($department) && $department !== '', function ($query) use ($department) {
                $query->where('departemen', $department);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('judul', 'like', "%{$search}%")
                        ->orWhere('deskripsi_singkat', 'like', "%{$search}%")
                        ->orWhere('konten', 'like', "%{$search}%");
                });
            })
            ->orderBy('urutan')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        $departemenProker = ProgramKerja::query()
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->values();

        return view('proker.index', [
            'programKerja' => $programKerja,
            'departemenProker' => $departemenProker,
            'selectedDepartment' => is_string($department) ? $department : '',
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $proker = ProgramKerja::query()->where('slug', $slug)->firstOrFail();

        return view('proker.show', [
            'proker' => $proker,
            'setting' => BemSetting::query()->first(),
        ]);
    }
}
