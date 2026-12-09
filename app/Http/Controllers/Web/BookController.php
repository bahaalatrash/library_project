<?php

namespace App\Http\Controllers\Web;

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


    public function __construct(protected  BookService $bookService) {}


    public function index()
    {
      $books = $this->bookService->index();
      return view('books.index', compact('books'));
    }


    ///lunna
    // public function index(Request $request)
    // {
    //     $books = $this->bookService->list(
    //         $request->only(['category_id', 'search'])
    //     );

    //     return view('books.index', compact('books'));
    // }

    public function create()
    {
        return view('books.create');
    }

    public function store(BookStoreRequest $request)
    {
        $data = $request->validated();

        $image = $request->file('image');
        unset($data['image']);

        $this->bookService->create($data, $image);

        return redirect()->route('books.index')
            ->with('success', 'Book created successfully');
    }

    public function show(Book $book)
    {
       $book = $this->bookService->show($book);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(BookUpdateRequest $request, Book $book)
    {
        $data = $request->validated();

        $image = $request->file('image');
        unset($data['image']);

        $this->bookService->update($data, $book, $image);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        $this->bookService->destroy($book);

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully');
    }
}
