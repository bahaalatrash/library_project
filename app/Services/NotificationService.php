<?php

namespace App\Services;

use App\Models\User;

class NotificationService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}



    public function index(User $user)
    {
        return $user->notifications()->latest()->paginate(10);
    }

    public function unreadNotifications(User $user)
    {
        return $user->unreadNotifications()
            ->latest()
            ->paginate(10);
    }


    public function unreadCount(User $user)
    {
        return $user->unreadNotifications()->count();
    }

    public function markAsRead(User $user, string $notificationId)
    {
        $notification = $user->notifications()->find($notificationId);

        if (!$notification) {
            return false;
        }

        $notification->markAsRead();

        return true;
    }

    public function markAllAsRead(User $user)
    {
        $user->unreadNotifications->each(function ($notification) {
            $notification->markAsRead();
        });

        return true;
    }
}
