<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class StudyFlowNotification extends Notification
{
    public function __construct(
        public readonly string $key,
        public readonly string $type,
        public readonly string $title,
        public readonly string $message,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, string>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'key' => $this->key,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
        ];
    }
}
