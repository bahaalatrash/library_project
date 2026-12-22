<?php

namespace App\Notifications;


use Illuminate\Notifications\Notification;

class NewBorrowRequestNotification extends Notification
{

    protected $borrowRequest;
    /**
     * Create a new notification instance.
     */
    public function __construct($borrowRequest)
    {
        $this->borrowRequest = $borrowRequest;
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
        return [
            'title' => 'New Borrow Request',
            'message' => 'A new borrow request has been submitted.',
            'borrow_request_id' => $this->borrowRequest->id,
            'customer_name' => $this->borrowRequest->user->name,
            'order_date' => $this->borrowRequest->order_date,
        ];
    }
}
