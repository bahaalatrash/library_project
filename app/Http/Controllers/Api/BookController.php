<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookeStoreRequest;
use App\Http\Requests\BookeUpdateRequest;
use App\Http\Requests\BookStoreRequest;
use App\Http\Requests\BookUpdateRequest;
use App\Models\Book;
use App\Services\BookService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(protected BookService $bookService) {}


    public function index(Request $request)
    {

        $books = $this->bookService->list($request->only(['category_id', 'search']));

        return response()->json([

            "data" => $books

        ]);
    }

    public function store(BookStoreRequest $request)
    {

        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $book = $this->bookService->create($data, $image);

        return response()->json([

            "message" => "book crested successfully",
            "data" => $book

        ], 201);
    }

    public function show(Book $book)
    {

        $book = $this->bookService->show($book);

        return response()->json([

            "data" => $book

        ]);
    }

    public function update(BookUpdateRequest $request, Book $book)
    {

        $data = $request->validated();
        $image = $request->file('image');
        unset($data['image']);

        $book = $this->bookService->update($data, $book, $image);

        return response()->json([

            "message" => "book updated successfully",
            "data" => $book
        ]);
    }

    public function destroy(Book $book)
    {

        $this->bookService->destroy($book);
        return response()->json([

            "message" => "book deleted successfully"
        ]);
    }
}
