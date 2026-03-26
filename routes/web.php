<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthViewController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\TaskViewController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('inicio');
});


/* Register y Login*/
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

/* Dashboard */

//Route::get('/dashboard', fn()=>view('dashboard.dashboard'))->middleware('auth')->name('dashboard');


/*---------------------------------------
| Rutas PÚBLICAS — sin autenticación
|---------------------------------------*/
Route::get('/', fn() => redirect('/login'));
Route::get('/login', [AuthViewController::class, 'login'])
    ->name('login');
Route::get('/register', [AuthViewController::class, 'register'])
    ->name('register');
/*---------------------------------------
| Rutas PROTEGIDAS — requiere auth
|---------------------------------------*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.dashboard');
    Route::get('/tasks', [TaskViewController::class, 'index'])
        ->name('tasks.index');
    Route::get('/tasks/create', [TaskViewController::class, 'create'])
        ->name('tasks.create');
    Route::get('/tasks/{id}/edit', [TaskViewController::class, 'edit'])
        ->name('tasks.edit');
});
