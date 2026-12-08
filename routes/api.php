<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\AuthorController;
use App\Http\Controllers\Api\GenreController;
use App\Http\Controllers\Api\ReaderController;
use App\Http\Controllers\Api\BookCopyController;
use App\Http\Controllers\Api\LoanController;

Route::apiResource('books', BookController::class);
Route::apiResource('authors', AuthorController::class);
Route::apiResource('genres', GenreController::class);
Route::apiResource('readers', ReaderController::class);
Route::apiResource('book-copies', BookCopyController::class);
Route::apiResource('loans', LoanController::class);
