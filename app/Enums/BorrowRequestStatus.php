<?php

namespace App\Enums;

enum BorrowRequestStatus:string
{
  case PREPARING ='preparing';
  case SENT = 'sent';
  case RECEIVED = 'received';
  case CANCELLED='cancelled';
}
