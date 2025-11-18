<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection; // <--- ADD THIS LINE

Route::get('/books', function (): AnonymousResourceCollection { 
    return BookResource::collection(Book::all());
});