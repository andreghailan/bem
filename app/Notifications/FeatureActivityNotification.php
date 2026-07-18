<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FeatureActivityNotification extends Notification
{
    use Queueable;

    public function __construct(
        private readonly string $message,
        private readonly string $feature,
        private readonly string $action,
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'feature_activity',
            'feature' => $this->feature,
            'action' => $this->action,
            'message' => $this->message,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
