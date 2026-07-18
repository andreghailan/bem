<?php

namespace App\Notifications;

use App\Models\LpjReport;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LpjUploadedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly LpjReport $lpj,
        private readonly User $uploader,
        private readonly string $sumberLabel,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'lpj_uploaded',
            'message' => sprintf(
                'LPJ baru diupload oleh %s (%s) dari %s: %s',
                $this->uploader->name,
                $this->lpj->uploader_role,
                $this->sumberLabel,
                $this->lpj->judul,
            ),
            'lpj_id' => $this->lpj->id,
            'uploader_name' => $this->uploader->name,
            'uploader_role' => $this->lpj->uploader_role,
            'sumber' => $this->sumberLabel,
            'judul' => $this->lpj->judul,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
