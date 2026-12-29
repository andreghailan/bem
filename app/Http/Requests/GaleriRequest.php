<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        $fotoRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'judul_kegiatan' => 'required|string|max:255',
            'foto' => $fotoRule . '|image|mimes:jpg,jpeg,png,webp|max:10240',
            'keterangan' => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'judul_kegiatan.required' => 'Judul kegiatan wajib diisi.',
            'judul_kegiatan.string' => 'Judul kegiatan harus berupa teks.',
            'judul_kegiatan.max' => 'Judul kegiatan maksimal 255 karakter.',
            'foto.required' => 'Foto galeri wajib diunggah.',
            'foto.uploaded' => 'Foto gagal diunggah. Periksa batas upload PHP dan ukuran file maksimal 10 MB.',
            'foto.image' => 'File yang dipilih harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto maksimal 10 MB.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'tanggal_kegiatan.date' => 'Tanggal kegiatan tidak valid.',
            'urutan.integer' => 'Urutan harus berupa angka bulat.',
            'urutan.min' => 'Urutan tidak boleh kurang dari 0.',
        ];
    }

    public function attributes(): array
    {
        return [
            'judul_kegiatan' => 'judul kegiatan',
            'foto' => 'foto galeri',
            'keterangan' => 'keterangan',
            'tanggal_kegiatan' => 'tanggal kegiatan',
            'urutan' => 'urutan',
        ];
    }
}
