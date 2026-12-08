<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('books', BookController::class);

Route::resource('authors', AuthorController::class);

Route::resource('genres', GenreController::class);

Route::resource('readers', ReaderController::class);

Route::resource('book-copies', BookCopyController::class);

Route::resource('loans', LoanController::class);


