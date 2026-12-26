<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Halaman umum (boleh dibuka tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

Route::get('/tentang', function () {
    return 'Warung Makan Puede berdiri sejak 2024.';
});

Route::get('/sapa/{nama}', function ($nama) {
    return 'Halo, ' . $nama . '! Selamat datang di warung kami.';
});

Route::get('/foods', [FoodController::class, 'index'])->name('foods.index');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
| ->name('login') WAJIB: middleware auth mencari nama itu.
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/dologin', [AuthController::class, 'dologin'])->name('dologin');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman yang WAJIB login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/foods/create', [FoodController::class, 'create'])->name('foods.create');
    Route::post('/foods', [FoodController::class, 'store'])->name('foods.store');
    Route::get('/foods/export', [FoodController::class, 'export'])->name('foods.export');
    
    Route::get('/foods/trash', [FoodController::class, 'trash'])->name('foods.trash');
    Route::put('/foods/{id}/restore', [FoodController::class, 'restore'])->name('foods.restore');
    Route::delete('/foods/{id}/force', [FoodController::class, 'forceDelete'])->name('foods.forceDelete');

    Route::get('/foods/{food}/edit', [FoodController::class, 'edit'])->name('foods.edit');
    Route::put('/foods/{food}', [FoodController::class, 'update'])->name('foods.update');
    Route::delete('/foods/{food}', [FoodController::class, 'destroy'])->name('foods.destroy');
});

/*
|--------------------------------------------------------------------------
| Detail menu (umum). Wildcard WAJIB paling akhir.
|--------------------------------------------------------------------------
*/
Route::get('/foods/{food}', [FoodController::class, 'show'])->name('foods.show');