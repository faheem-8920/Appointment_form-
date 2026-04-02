<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Admin_middleware;
use App\Http\Middleware\User_middleware;
use App\Http\Middleware\Employ_middleware;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;


Route::get('/', function () {
    return view('Form');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        // return view('dashboard');
        if (Auth::user()->role == 'user') {
            return view('welcome');
        } else {
            return view('dashboard');
        }
    })->name('dashboard');
});

Route::middleware([Admin_middleware::class])->group(function () {
    Route::get('/admin', function () {
        return view('/dashboard');
    })->name('dashboard');
});

Route::middleware([User_middleware::class])->group(function () {
    Route::get('/user', function () {
        return view('welcome');
    })->name('welcome');
});

Route::middleware([Employ_middleware::class])->group(function () {
    Route::get('/employ', function () {
        return view('employ');
    })->name('employ');
});



Route::post('/submit', [UserController::class, 'formdata']);



Route::get('/students', [StudentController::class, 'index']);
Route::get('/students/create', [StudentController::class, 'create']);
Route::POST('/students/store', [StudentController::class, 'store']);
Route::get('/students/edit/{id}', [StudentController::class, 'edit']);
Route::post('/students/update/{id}', [StudentController::class, 'update']);
Route::get('/students/delete/{id}', [StudentController::class, 'destroy']);
