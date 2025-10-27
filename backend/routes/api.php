<?php
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/users', function (Request $request) {
    return UserResource::collection(User::all()); // <-- Added semicolon
}); // <-- Added semicolon