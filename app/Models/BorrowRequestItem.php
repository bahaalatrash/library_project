<?php

namespace App\Models;
//add fillable

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
#[Fillable(
    'borrow_request_id',
    'book_id',
    'quantity',
    'return_date'
)]
class BorrowRequestItem extends Model
{
    use HasFactory;


public function borrowRequest()
{
    return $this->belongsTo(BorrowRequest::class, 'borrow_request_id', 'id');
}


    public function book(){
        return $this->belongsTo(Book::class,'book_id','id');
    }
}
