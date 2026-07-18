<?php

namespace App\Http\Requests;

use App\Models\Anggota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnggotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        $anggota = $this->route('anggota');
        $id = $anggota instanceof Anggota ? $anggota->id : null;

        return [
            'nama' => 'required|string|max:255',
            'nim' => ['nullable', 'string', 'max:50', Rule::unique('anggota', 'nim')->ignore($id)],
            'jabatan' => 'required|string|max:255',
            'departemen' => 'nullable|string|max:150',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'urutan' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
