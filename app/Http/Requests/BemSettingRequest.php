<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BemSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['super_admin', 'admin']);
    }

    public function rules(): array
    {
        return [
            'nama_bem' => 'required|string|max:255',
            'universitas' => 'nullable|string|max:255',
            'fakultas' => 'nullable|string|max:255',
            'periode' => 'nullable|string|max:100',
            'visi' => 'nullable|string',
            'misi' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'foto_presma' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'nama_presma' => 'nullable|string|max:255',
            'nim_presma' => 'nullable|string|max:50',
            'prodi_presma' => 'nullable|string|max:255',
            'foto_wapresma' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'nama_wapresma' => 'nullable|string|max:255',
            'nim_wapresma' => 'nullable|string|max:50',
            'prodi_wapresma' => 'nullable|string|max:255',
            'link_youtube_profile' => 'nullable|url|max:255',
            'instagram_username' => 'nullable|string|max:100',
            'warna_primer' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
            'warna_sekunder' => ['nullable', 'regex:/^#([A-Fa-f0-9]{6})$/'],
        ];
    }
}
