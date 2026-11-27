<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books', BookController::class);

Route::get('/borrowings', [BorrowingController::class, 'index'])
    ->name('borrowings.index');

Route::get('/borrowings/create', [BorrowingController::class, 'create'])
    ->name('borrowings.create');

Route::post('/borrowings', [BorrowingController::class, 'store'])
    ->name('borrowings.store');

Route::patch('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
    ->name('borrowings.return');