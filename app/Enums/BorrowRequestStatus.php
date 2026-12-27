<?php

namespace App\Enums;

enum BorrowRequestStatus: string
{
    case PENDING = 'pending';
    case REJECTED = 'rejected';
    case PREPARING = 'preparing';
    case SENT = 'sent';
    case RECEIVED = 'received';
    case CANCELLED = 'cancelled';
}
