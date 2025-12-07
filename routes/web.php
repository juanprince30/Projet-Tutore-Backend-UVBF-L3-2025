<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DrugController;
use App\Http\Controllers\DrugStoreController;
use App\Http\Controllers\ReservationController;

Route::get('/', function () {
    return view('main.main');
})->name('main');

Route::get('/login', [AuthController::class, 'show_login'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function(){
    Route::get('/pharmarcie', [DrugStoreController::class, 'index'])->name('drugstore.index');
    Route::get('/medicament', [DrugController::class, 'index'])->name('drug.index');
    Route::get('/add_medicament', [DrugController::class, 'create'])->name('drug.add');
    Route::get('/show_medicament/{id}', [DrugController::class, 'show'])->name('drug.show');
    Route::get('/edit_medicament/{id}', [DrugController::class, 'edit'])->name('drug.edit');
    Route::put('/update_medicament/{id}', [DrugController::class, 'update'])->name('drug.update');
    Route::post('/store_medicament', [DrugController::class, 'store'])->name('drug.store');
    Route::get('/add_pharmarcie', [DrugStoreController::class, 'create'])->name('drugstore.add');
    Route::post('/store_pharmacie', [DrugStoreController::class, 'store'])->name('drugstore.store');
    Route::get('/reservation', [ReservationController::class, 'index'])->name('reservation.index');
    Route::put('/update_reservation/{id}', [ReservationController::class, 'update'])->name('reservation.update');
    Route::put('/update_livraison/{id}', [ReservationController::class, 'update_payement'])->name('payement.update');
    Route::delete('/delete_parmarcie/{id}', [DrugStoreController::class, 'destroy'])->name('drugstore.destroy');
});
