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
            'foto' => $fotoRule . '|image|mimes:jpg,jpeg,png,webp|max:4096',
            'keterangan' => 'nullable|string',
            'tanggal_kegiatan' => 'nullable|date',
            'urutan' => 'nullable|integer|min:0',
        ];
    }
}
