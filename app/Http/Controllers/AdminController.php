<?php
 
namespace App\Http\Controllers;
 
use App\Models\Book;
 
class AdminController extends Controller
{
    public function dashboard()
    {
        $books = Book::all();
 
        return view('admin.dashboard', compact('books'));
    }
}