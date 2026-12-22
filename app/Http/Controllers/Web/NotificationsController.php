<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}


    public function index()
    {
        $notifications = $this->notificationService->index(auth()->user());

        return view('notifications.index', compact('notifications'));
    }

    public function unread()
    {
        $notifications = $this->notificationService->unreadNotifications(auth()->user());

        return view('notifications.index', compact('notifications'));
    }

    public function markAsRead(string $notificationId)
    {
        $result = $this->notificationService->markAsRead(
            auth()->user(),
            $notificationId
        );

        if (!$result) {
            return back()->with('error', 'Notification not found.');
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllAsRead()
    {
        $this->notificationService->markAllAsRead(auth()->user());

        return back()->with('success', 'All notifications marked as read.');
    }
}
