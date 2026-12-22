<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}


    public function index()
    {
        $notifications = $this->notificationService->index(auth()->user());

        return $this->success('success', $notifications);
    }

    public function unread()
    {
        $notifications = $this->notificationService->unreadNotifications(auth()->user());

        return $this->success('success', $notifications);
    }


    public function unreadCount()
    {
        $count = $this->notificationService->unreadCount(auth()->user());

        return $this->success('success', ['unread_count' => $count]);
    }


    public function markAsRead(string $notificationId)
    {
        $result = $this->notificationService->markAsRead(
            auth()->user(),
            $notificationId
        );

        if (!$result) {

            return $this->failed('Notification not found', 404);
        }

        return $this->success('Notification marked as read.', null);
    }


    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(auth()->user());

        return $this->success('All notifications marked as read.', null);
    }
}
