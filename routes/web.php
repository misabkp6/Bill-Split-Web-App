<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ExpenseController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

//Route::get('/', [ExpenseController::class, 'index']);
Route::post('/expenses', [ExpenseController::class, 'store']);
Route::get('/clear', [ExpenseController::class, 'clear']);

use App\Http\Controllers\BillController;

Route::get('/bills/create', [BillController::class, 'create'])->name('bills.create');
Route::post('/bills', [BillController::class, 'store'])->name('bills.store');
Route::get('/bills/{id}', [BillController::class, 'show'])->name('bills.show');

use App\Http\Controllers\FriendController;
Route::post('/bills/{bill}/friends', [FriendController::class, 'store'])->name('friends.store');

use App\Http\Controllers\ItemController;
Route::post('/bills/{bill}/items', [ItemController::class, 'store'])->name('items.store');

Route::delete('/bills/{id}', [BillController::class, 'destroy'])->name('bills.destroy');
