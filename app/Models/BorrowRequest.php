<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
//add fillable

#[Fillable(
    'user_id',
    'status',
    'total_price',
    'order_date',
    'address',
    'payment_method',
    'payment_status'
)]
class BorrowRequest extends Model
{
    use HasFactory;
    public function BorrowRequestsItems (){
        return $this->hasMany(BorrowRequestItem::class,'borrow_request_id');
    }
    public function user(){
        return $this->belongsTo(User::class);
    }

}
