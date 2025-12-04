<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection; // <--- ADD THIS LINE

Route::get('/books', function (): AnonymousResourceCollection { 
    $query =$request->query('q');

   if ($query) {
        $books = Book::where('title', 'like', "%{$query}%")
                     ->orWhere('author', 'like', "%{$query}%")
                     ->orWhere('description', 'like', "%{$query}%")
                     ->get();
    } else {
        $books = Book::all();
    }
    return BookResource::collection(Book::all());
});