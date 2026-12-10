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
}
