<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('user_id', 'book_id')]
class Favorite extends Model
{

    public function user()
    {

        return $this->belongTo(User::class);
    }

    public function books(){


        return $this->hasMany(Book::class);
    }
}
