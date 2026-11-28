<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::get('/foods/featured', [FoodController::class, 'featured'])
    ->name('foods.featured');

Route::get('/foods/filter/{value?}', function ($value = null) {
    if ($value) {
        return redirect()->route('foods.index', [
            'category' => $value
        ]);
    }

    return redirect()->route('foods.index');
})->name('foods.filter');

Route::resource('foods', FoodController::class)
    ->only(['create', 'store', 'edit', 'update', 'destroy'])
    ->middleware('auth');

Route::resource('foods', FoodController::class)
    ->only(['index', 'show']);
