<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(
    'category_id',
    'title',
    'author',
    'quantity',
    'available_quantity',
    'price',
    'description',
    'image_path'
)]

//luna
class Book extends Model
{

    use HasFactory;

    public function category()
    {

        return $this->belongsTo(Category::class);
    }

    public function favorites(){


        return $this->belongsToMany(Favorite::class);
    }




    public function borrowRequestItems()
    {
        return $this->hasMany(BorrowRequestItem::class, 'book_id', 'id');
    }


    public function borrowRequests()
    {
        return $this->belongsToMany(BorrowRequest::class, 'borrow_request_items', 'book_id', 'borrow_request_id');
    }


}
