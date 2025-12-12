<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




Route::middleware(['auth','admin'])->group(function(){

    // blogs admin
    Route::resource('/blogs', BlogController::class)->except(['index','show']);
    Route::get('/blogTrash', [BlogController::class, 'trash'])->name('blogTrash');
    Route::get('/blogsRestore/{id}', [BlogController::class, 'restore'])->name('blogs.restore');
    Route::delete('/blogsForceDelete/{id}', [BlogController::class, 'forceDelete'])->name('blogs.forceDelete');

    // categories admin
    Route::resource('/categories', CategoryController::class)->except(['index','show']);
    Route::get('/categoriesRestore/{id}', [CategoryController::class, 'restore'])->name('categories.restore');
    Route::get('/categoryTrash', [CategoryController::class, 'trash'])->name('categoryTrash');
    Route::delete('/categoriesForceDelete/{id}', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');
});

Route::middleware('auth')->group(function () {

    // blogs user
    Route::resource('/blogs', BlogController::class)->only(['index', 'show']);

    // categories user
    Route::resource('/categories', CategoryController::class)->only(['index', 'show']);

    //filter user
    Route::post('/filter', [BlogController::class, 'filter'])->name('filtering');

    // favorites user
    Route::post('/favorites/{blog}', [BlogController::class, 'addToFavorite'])->name('addToFavorites');
    Route::post('/favoritesremove/{blog}', [BlogController::class, 'removeFromFavorite'])->name('removeFromFavorite');
    Route::get('/favorites',[BlogController::class,'favorites'])->name('favorites');
});








// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::resource('/blogs', BlogController::class)->except(['index', 'show']);
//     Route::get('/blogTrash', [BlogController::class, 'trash'])->name('blogTrash');
//     Route::get('/blogsRestore/{id}', [BlogController::class, 'restore'])->name('blogs.restore');
//     Route::delete('/blogsForceDelete/{id}', [BlogController::class, 'forceDelete'])->name('blogs.forceDelete');
// });



// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::resource('/categories', CategoryController::class)->except(['index', 'show']);
//     Route::get('/categoriesRestore/{id}', [CategoryController::class, 'restore'])->name('categories.restore');
//     Route::get('/categoryTrash', [CategoryController::class, 'trash'])->name('categoryTrash');
//     Route::delete('/categoriesForceDelete/{id}', [CategoryController::class, 'forceDelete'])->name('categories.forceDelete');
// });

// Route::middleware('auth')->group(function () {
//     Route::resource('/categories', CategoryController::class)->only(['index', 'show']);
//     Route::post('/filter', [BlogController::class, 'filter'])->name('filtering');
//     Route::post('/favorites/{blog}', [BlogController::class, 'addToFavorite'])->name('addToFavorites');
//     Route::post('/favoritesremove/{blog}', [BlogController::class, 'removeFromFavorite'])->name('removeFromFavorite');
//     Route::get('/favorites', [BlogController::class, 'favorites'])->name('favorites');
//     Route::resource('/blogs', BlogController::class)->only(['index', 'show']);
// });


require __DIR__ . '/auth.php';
