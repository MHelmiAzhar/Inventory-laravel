<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('/dashboard', [CategoryController::class, 'show']);
// });

Route::get('/category', [CategoryController::class, 'show']);
Route::get('/category/create', [CategoryController::class, 'create']);
// Route::post('register', [RegisterController::class, 'register']);

// routes/web.php

Route::resource('categories', CategoryController::class);
Route::resource('items', ItemController::class);
