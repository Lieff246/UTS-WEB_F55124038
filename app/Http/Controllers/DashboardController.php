<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Book;

class DashboardController extends Controller
{
    public function index()
    {
        $categoryCount = Category::count();
        $bookCount = Book::count();

        $latestCategories = Category::latest()->take(5)->get();
        $latestBooks = Book::latest()->take(5)->get();

        return view('dashboard', compact(
            'categoryCount',
            'bookCount',
            'latestCategories',
            'latestBooks'
        ));
    }
}