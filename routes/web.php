<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

// halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// login
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

// register
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

// dashboard
Route::get('/dashboard', function () {
    $recentProducts = \App\Models\Produk::orderBy('created_at', 'desc')->take(5)->get();
    return view('dashboard', compact('recentProducts'));
})->middleware(['auth'])->name('dashboard');

// halaman yang harus login
Route::middleware(['auth'])->group(function () {

    Route::resource('produk', ProdukController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

// admin
Route::middleware(['auth','admin'])->group(function () {
    Route::get('/admin',[AdminController::class,'dashboard'])->name('admin.dashboard');
});

// auth bawaan breeze
require __DIR__.'/auth.php';