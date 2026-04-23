<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('books.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all(); 
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        Book::create([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publish_year' => $request->publish_year,
            'stock' => $request->stock
        ]);

        return redirect('/books');
    }

    public function show($id)
    {
        $book = Book::with('category')->find($id);
        return view('books.show', compact('book'));
    }

    public function edit($id)
    {
        $book = Book::find($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        $book->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'author' => $request->author,
            'publish_year' => $request->publish_year,
            'stock' => $request->stock
        ]);

        return redirect('/books');
    }
    public function destroy($id)
    {
        Book::destroy($id);
        return redirect('/books');
    }
}