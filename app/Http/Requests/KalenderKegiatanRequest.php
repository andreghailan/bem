<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KalenderKegiatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        return [
            'judul_event' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'warna' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'tipe' => ['required', Rule::in(['proker', 'hari_libur', 'pengumuman', 'internal'])],
            'is_published' => 'nullable|boolean',
        ];
    }
}
