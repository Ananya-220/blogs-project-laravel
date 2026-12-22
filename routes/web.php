<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RolesPermissionsController;
use App\Http\Controllers\Admin\UsersController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('index');

// Register Page
Route::get('/register', [RegisterController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisterController::class, 'store'])->middleware('guest');

// Login Page
Route::get('/login', [SessionsController::class, 'create'])->name('login')->middleware('guest');
Route::post('/login', [SessionsController::class, 'store'])->middleware('guest');

// Dashboard Page
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Posts Page
Route::resource('/posts', PostsController::class);

// Category Page
Route::resource('/category', CategoryController::class);

// Users Page
Route::resource('/users', UsersController::class);

// Roles and Permissions Page
Route::resource('/roles' , RolesPermissionsController::class);
Route::get('/roles/{role}/permissions', [RolesPermissionsController::class, 'getPermissions'])
    ->name('roles.permissions');
Route::put('/roles/{role}/permissions',
    [RolesPermissionsController::class,'updatePermissions']
)->name('roles.permissions.update');
Route::get('/roles/{role}/delete', [RolesPermissionsController::class, 'destroyModal'])
    ->name('roles.delete');

// Logout Page
Route::post('/logout', [DashboardController::class, 'destroy'])->name('logout')->middleware('auth');
