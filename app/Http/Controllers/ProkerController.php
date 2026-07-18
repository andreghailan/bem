<?php

namespace App\Http\Controllers;

use App\Models\BemSetting;
use App\Models\ProgramKerja;
use Illuminate\View\View;

class ProkerController extends Controller
{
    public function show(string $slug): View
    {
        $proker = ProgramKerja::query()->where('slug', $slug)->firstOrFail();

        return view('proker.show', [
            'proker' => $proker,
            'setting' => BemSetting::query()->first(),
        ]);
    }
}
