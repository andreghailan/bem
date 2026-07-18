<?php

namespace App\Http\Controllers;

use App\Http\Requests\BemSettingRequest;
use App\Models\BemSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BemSettingController extends Controller
{
    public function index(): View
    {
        $setting = BemSetting::query()->first();
        return view('dashboard.bem.settings.index', compact('setting'));
    }

    public function store(BemSettingRequest $request): RedirectResponse
    {
        if (BemSetting::query()->exists()) {
            return redirect()->route('dashboard.bem-settings.index')->with('success', 'Pengaturan sudah tersedia, silakan edit data yang ada.');
        }

        $data = $request->validated();
        $data = $this->handleUploads($request, $data);

        BemSetting::create($data);

        return redirect()->route('dashboard.bem-settings.index')->with('success', 'Pengaturan BEM berhasil disimpan.');
    }

    public function edit(BemSetting $bem_setting): View
    {
        return view('dashboard.bem.settings.index', ['setting' => $bem_setting]);
    }

    public function update(BemSettingRequest $request, BemSetting $bem_setting): RedirectResponse
    {
        $data = $request->validated();
        $data = $this->handleUploads($request, $data, $bem_setting);

        $bem_setting->update($data);

        return redirect()->route('dashboard.bem-settings.index')->with('success', 'Pengaturan BEM berhasil diperbarui.');
    }

    private function handleUploads(BemSettingRequest $request, array $data, ?BemSetting $setting = null): array
    {
        foreach (['logo', 'foto_presma', 'foto_wapresma'] as $field) {
            if ($request->hasFile($field)) {
                if ($setting && $setting->{$field}) {
                    Storage::disk('public')->delete($setting->{$field});
                }
                $data[$field] = $request->file($field)->store('bem/settings', 'public');
            }
        }

        return $data;
    }
}
