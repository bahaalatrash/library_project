<?php

namespace App\Services;

use App\Http\Requests\BookeStoreRequest;
use App\Http\Requests\BookeUpdateRequest;
use App\Models\Book;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BookService
{
    /**
     * Create a new class instance.a
     */
    public function __construct() {}

    private function storeImage(UploadedFile $image)
    {

        return $image->store('books', 'public');
    }

    private function deleteImage(?string $path)
    {         //added a if condition to check if the path is not null and if the file exists before attempting to delete it
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
    // web
    public function create(array $data, ?UploadedFile $image = null)
    {



        if ($image) {

            $data['image_path'] = $this->storeImage($image);
        }

        return Book::query()->create([

            "category_id" => $data['category_id'],
            "title" => $data['title'],
            "author" => $data['author'],
            "quantity" => $data['quantity'],
            "available_quantity" => $data['quantity'],
            "price" => $data['price'],
            "description" => $data['description'],
            "image_path" => $data['image_path']

        ]);
    }

    public function list(array $filters)
    {

        $book = Book::query()->with('category');

        if (isset($filters['category_id'])) {

            $book->where('category_id', $filters['category_id']);
        }
        $search = $filters['search'] ?? null;
        $search = $filters['search'];
        if ($search) {

            $book->where(function ($query)
            use ($search) {
                $query()->where('name', 'like', "%$search%")
                    ->orWhereHas('category', function ($query)
                    use ($search) {
                        $query()->where('name', 'like', "%$search%");
                    });
            });
        }

        return $book->latest()->paginate(10);
    }






    ///bahaa was here
    public function index()
    {

        return Book::query()
            ->with('category')
            ->latest()
            ->paginate(10);
    }




    ///luna
    // public function show(Book $book)
    // {

    //     return $book;
    // }




    //done
    public function show(Book $book)
    {

        return $book->load('category');
    }



    public function store(array $data)
    {

        return Book::query()->create($data);
    }

    public function update(array $data, Book $book, ?UploadedFile $image = null)
    {
        if (isset($data['quantity'])) {

            $borrowed = $book->quantity - $book->available_quantity;

            $data['available_quantity'] =  $data['quantity'] - $borrowed;
        }
        if ($image) {

            $this->deleteImage($book->image_path);

            $data['image_path'] = $this->storeImage($image);
        }

        $book->update($data);
        return $book->load('category');
    }

    public function destroy(Book $book)
    {

        $this->deleteImage($book->image_path);
        $book->delete();
    }
}
