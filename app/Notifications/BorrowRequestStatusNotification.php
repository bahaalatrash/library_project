<?php

namespace App\Notifications;


use Illuminate\Notifications\Notification;

class BorrowRequestStatusNotification extends Notification
{
    protected $borrowRequest, $status;


    /**
     * Create a new notification instance.
     */
    public function __construct($borrowRequest, $status)
    {
        $this->borrowRequest = $borrowRequest;
        $this->status = $status;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }



    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $message = match ($this->status) {
            'preparing' => 'Your borrow request is being prepared.',
            'sent' => 'Your borrow request has been sent.',
            'received' => 'Your borrow request has been received.',
            'cancelled' => 'Your borrow request has been cancelled.',
            default => 'Your borrow request status has been updated.',
        };

        return [
            'title' => 'Borrow Request Status Updated',
            'message' => $message,
            'borrow_request_id' => $this->borrowRequest->id,
            'status' => $this->status,
            'order_date' => $this->borrowRequest->order_date,
        ];
    }
}
