<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route :: post('/submit-query',[App\Http\Controllers\QueryController::class, 'submitQuery']);
require __DIR__.'/auth.php';
