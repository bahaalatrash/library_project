<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    public function borrowRequestsItems (){
        
        return $this->hasMany(BorrowRequestItem::class,'borrow_request_id');
    }

}
