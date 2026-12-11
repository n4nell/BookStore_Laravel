<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return view('admin.books', [
            'books' => Book::with('category')->get(),
            'categories' => Category::all(),
        ]);
    }

    public function store(Request $request)
    {
        Book::create($request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'synopsis' => 'nullable',
        ]));

        return back();
    }

    public function update(Book $book, Request $request)
    {
        $book->update($request->validate([
            'category_id' => 'required',
            'title' => 'required',
            'author' => 'required',
            'price' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'synopsis' => 'nullable',
        ]));

        return back();
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return back();
    }
}
