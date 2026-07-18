<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\BemSetting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    public function index(Request $request): View
    {
        $query = Artikel::query()->where('is_published', true);

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->string('kategori'));
        }

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $artikel = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('artikel.index', [
            'artikel' => $artikel,
            'setting' => BemSetting::query()->first(),
        ]);
    }

    public function show(string $slug): View
    {
        $artikel = Artikel::query()
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $related = Artikel::query()
            ->where('is_published', true)
            ->where('id', '!=', $artikel->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('artikel.show', [
            'artikel' => $artikel,
            'related' => $related,
            'setting' => BemSetting::query()->first(),
        ]);
    }

    public function berita(Request $request): View
    {
        $query = Artikel::query()
            ->where('is_published', true)
            ->where('kategori', 'berita');

        if ($request->filled('q')) {
            $search = trim((string) $request->q);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('ringkasan', 'like', "%{$search}%")
                    ->orWhere('konten', 'like', "%{$search}%");
            });
        }

        $artikel = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('artikel.index', [
            'artikel' => $artikel,
            'setting' => BemSetting::query()->first(),
            'mode' => 'berita',
        ]);
    }
}
