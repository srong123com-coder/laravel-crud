<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class BookController extends Controller
{
    //
    public function index()
    {
        $books = Book::all();
        return view('books.index', ['books' => $books]);
    }
    public function create()
    {
        return view('books.create');
    }
    public function  store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric',
            'description' => 'nullable',
        ]);
        Book::create($data);

        return redirect()->route('book.index')
            ->with('success', 'Book created successfully!');
    }
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }
    public function update(Request $request, Book $book) // Fixed parameter order here
    {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|numeric', // Changed 'decimal:0,2' to 'numeric' for safer type handling
            'description' => 'nullable',
        ]);

        // Pass the $data array inside the update method
        $book->update($data);

        return redirect(route('book.index'))->with('success', 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('book.index')
            ->with('success', 'Book deleted successfully!');
    }
}
