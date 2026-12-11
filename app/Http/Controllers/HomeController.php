<?php

namespace App\Http\Controllers;

use App\Models\Book;

class HomeController extends Controller
{
    public function index()
    {
        $q = request('q');

        $books = Book::with('category')
            ->when($q, fn ($query) => $query->where('title', 'like', "%$q%")->orWhere('author', 'like', "%$q%"))
            ->when(request('category'), fn ($query) => $query->where('category_id', request('category')))
            ->get();

        return view('home', ['books' => $books, 'categories' => \App\Models\Category::all()]);
    }

    public function about()
    {
        return view('about');
    }

    // Contact admin via WhatsApp
    public function contact()
    {
        return view('contact');
    }

    // Detail buku + sinopsis
    public function show(Book $book)
    {
        return view('book-detail', ['book' => $book]);
    }
}
