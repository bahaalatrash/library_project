<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(
    'borrow_request_id',
    'book_id',
    'quantity',
    'book_price',
    'return_date',
    'returned_at'
)]
class BorrowRequestItem extends Model
{
    public function borrowRequest()
    {
        return $this->hasOne(BorrowRequest::class, 'borrow_request_id');
    }
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
