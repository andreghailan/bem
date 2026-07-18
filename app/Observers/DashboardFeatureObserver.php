<?php

namespace App\Observers;

use App\Models\User;
use App\Notifications\FeatureActivityNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;

class DashboardFeatureObserver
{
    public function created(Model $model): void
    {
        $this->notify('dibuat', $model);
    }

    public function updated(Model $model): void
    {
        $this->notify('diperbarui', $model);
    }

    public function deleted(Model $model): void
    {
        $this->notify('dihapus', $model);
    }

    private function notify(string $action, Model $model): void
    {
        if (!Auth::check()) {
            return;
        }

        $actor = Auth::user();
        if (!$actor->hasAnyRole(['super_admin', 'admin', 'kementerian', 'departemen'])) {
            return;
        }

        $recipients = $this->resolveRecipients($actor);
        if ($recipients->isEmpty()) {
            return;
        }

        $feature = $this->featureLabel($model);
        $name = $this->resourceName($model);
        $message = sprintf('%s %s %s: %s', $feature, $action, $this->actorLabel($actor), $name);

        Notification::send($recipients, new FeatureActivityNotification($message, $feature, $action));
    }

    private function resolveRecipients(User $actor)
    {
        if ($actor->isAdminLevel()) {
            return User::query()
                ->role(['super_admin', 'admin', 'kementerian', 'departemen'])
                ->where('id', '!=', $actor->id)
                ->get();
        }

        if ($actor->hasRole('kementerian')) {
            $adminIds = User::query()->role(['super_admin', 'admin'])->pluck('id');
            $sameKemenIds = User::query()
                ->role(['kementerian', 'departemen'])
                ->where('kementerian_id', $actor->kementerian_id)
                ->pluck('id');

            return User::query()->whereIn('id', $adminIds->merge($sameKemenIds)->unique())->where('id', '!=', $actor->id)->get();
        }

        if ($actor->hasRole('departemen')) {
            $adminIds = User::query()->role(['super_admin', 'admin'])->pluck('id');
            $kemenIds = User::query()
                ->role('kementerian')
                ->where('kementerian_id', $actor->kementerian_id)
                ->pluck('id');
            $sameDepIds = User::query()
                ->role('departemen')
                ->where('departemen_id', $actor->departemen_id)
                ->pluck('id');

            return User::query()->whereIn('id', $adminIds->merge($kemenIds)->merge($sameDepIds)->unique())->where('id', '!=', $actor->id)->get();
        }

        return collect();
    }

    private function featureLabel(Model $model): string
    {
        return match (class_basename($model)) {
            'Kementerian' => 'Kementerian',
            'Departemen' => 'Departemen',
            'User' => 'Pengguna',
            'Project' => 'Proyek',
            'Task' => 'Task',
            'Aspirasi' => 'Aspirasi',
            'BemSetting' => 'Pengaturan BEM',
            'NilaiUtama' => 'Nilai Utama',
            'ProgramKerja' => 'Program Kerja',
            'Anggota' => 'Anggota',
            'Layanan' => 'Layanan',
            'Artikel' => 'Artikel/Berita',
            'Galeri' => 'Galeri',
            'InstagramPost' => 'Instagram Post',
            'KalenderKegiatan' => 'Kalender Kegiatan',
            'LpjReport' => 'LPJ',
            default => class_basename($model),
        };
    }

    private function resourceName(Model $model): string
    {
        foreach (['name', 'title', 'judul', 'nama_layanan', 'judul_event', 'email'] as $field) {
            if (!empty($model->{$field})) {
                return (string) $model->{$field};
            }
        }

        return '#' . $model->getKey();
    }

    private function actorLabel(User $actor): string
    {
        $role = $actor->getRoleNames()->first() ?? 'user';
        return sprintf('oleh %s (%s)', $actor->name, $role);
    }
}
