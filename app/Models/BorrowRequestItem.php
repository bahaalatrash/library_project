<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequestItem extends Model
{
    public function BorrowRequest(){
        return $this->hasOne(BorrowRequest::class,'borrow_request_id');
    }
}
