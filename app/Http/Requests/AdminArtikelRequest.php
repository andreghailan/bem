<?php

namespace App\Http\Requests;

use App\Models\Artikel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminArtikelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        $artikel = $this->route('artikel_admin');
        $id = $artikel instanceof Artikel ? $artikel->id : null;

        return [
            'judul' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('artikel', 'slug')->ignore($id)],
            'ringkasan' => 'nullable|string|max:600',
            'konten' => 'nullable|string',
            'gambar_cover' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'penulis' => 'nullable|string|max:255',
            'kategori' => ['required', Rule::in(['artikel', 'berita', 'pengumuman'])],
            'is_published' => 'nullable|boolean',
            'published_at' => 'nullable|date',
        ];
    }
}
