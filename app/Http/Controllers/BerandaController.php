<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Artikel;
use App\Models\BemSetting;
use App\Models\Galeri;
use App\Models\InstagramPost;
use App\Models\KalenderKegiatan;
use App\Models\Layanan;
use App\Models\NilaiUtama;
use App\Models\ProgramKerja;
use App\Models\Departemen;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        $setting = BemSetting::query()->first();

        $nilaiUtama = NilaiUtama::query()->orderBy('urutan')->get();
        $programKerja = ProgramKerja::query()->orderBy('urutan')->latest('id')->get();
        $layanan = Layanan::query()->where('is_active', true)->orderBy('urutan')->get();
        $galeri = Galeri::query()->orderBy('urutan')->latest('tanggal_kegiatan')->take(18)->get();
        $instagramPosts = InstagramPost::query()->orderBy('urutan')->take(3)->get();
        $beritaTerkini = Artikel::query()
            ->where('is_published', true)
            ->where('kategori', 'berita')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $artikelTerbaru = Artikel::query()
            ->where('is_published', true)
            ->where('kategori', 'artikel')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $anggota = Anggota::query()
            ->where('is_active', true)
            ->orderBy('urutan')
            ->get();

        $departemenProker = ProgramKerja::query()
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->values();

        $departemenAnggota = Anggota::query()
            ->where('is_active', true)
            ->whereNotNull('departemen')
            ->distinct()
            ->orderBy('departemen')
            ->pluck('departemen')
            ->values();

        $kalenderEvents = KalenderKegiatan::query()
            ->where('is_published', true)
            ->orderBy('tanggal_mulai')
            ->get()
            ->map(function (KalenderKegiatan $item) {
                $endDate = $item->tanggal_selesai?->copy()->addDay()->toDateString();

                return [
                    'title' => $item->judul_event,
                    'start' => optional($item->tanggal_mulai)->toDateString(),
                    'end' => $endDate,
                    'backgroundColor' => $item->warna ?: '#0f766e',
                    'borderColor' => $item->warna ?: '#0f766e',
                    'extendedProps' => [
                        'deskripsi' => $item->deskripsi,
                        'tipe' => $item->tipe,
                    ],
                ];
            })
            ->values();

        $departemenModels = Departemen::all()->keyBy('name');

        return view('beranda.index', [
            'setting' => $setting,
            'nilaiUtama' => $nilaiUtama,
            'programKerja' => $programKerja,
            'layanan' => $layanan,
            'galeri' => $galeri,
            'instagramPosts' => $instagramPosts,
            'beritaTerkini' => $beritaTerkini,
            'artikelTerbaru' => $artikelTerbaru,
            'anggota' => $anggota,
            'departemenProker' => $departemenProker,
            'departemenAnggota' => $departemenAnggota,
            'kalenderEvents' => $kalenderEvents,
            'departemenModels' => $departemenModels,
        ]);
    }
}
