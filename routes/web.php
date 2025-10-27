<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\BorrowRecordController;

Route::get('/', function () {
    return redirect()->route('borrowers.index');
});

Route::resource('borrowers', BorrowerController::class);
Route::resource('borrow_records', BorrowRecordController::class);
