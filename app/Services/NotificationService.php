<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Events\NotificationSent;

class NotificationService
{
    /**
     * Create a notification for one user. Database row is always saved.
     * Real-time broadcast only happens if $broadcast is true (Category A
     * events) — email-only records (Category B) pass false.
     */
    public static function send(
        User $recipient,
        string $type,
        string $title,
        string $message,
        ?User $actor = null,
        ?array $data = null,
        bool $broadcast = true
    ): Notification {
        $notification = Notification::create([
            'notifiable_type' => User::class,
            'notifiable_id' => $recipient->id,
            'actor_id' => $actor?->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        if ($broadcast) {
            event(new NotificationSent($notification));
        }

        return $notification;
    }

    /**
     * Same as send(), but for many recipients at once (e.g. every student
     * enrolled in a course whose result just got approved).
     */
    public static function sendToMany(
        iterable $recipients,
        string $type,
        string $title,
        string $message,
        ?User $actor = null,
        ?array $data = null,
        bool $broadcast = true
    ): void {
        foreach ($recipients as $recipient) {
            static::send($recipient, $type, $title, $message, $actor, $data, $broadcast);
        }
    }
}
