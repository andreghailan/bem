<?php

namespace App\Http\Requests;

use App\Models\ProgramKerja;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProgramKerjaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        $programKerja = $this->route('program_kerja');
        $id = $programKerja instanceof ProgramKerja ? $programKerja->id : null;

        return [
            'judul' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', Rule::unique('program_kerja', 'slug')->ignore($id)],
            'deskripsi_singkat' => 'nullable|string|max:500',
            'konten' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'departemen' => 'nullable|string|max:150',
            'status' => ['required', Rule::in(['aktif', 'selesai', 'rencana'])],
            'urutan' => 'nullable|integer|min:0',
        ];
    }
}
