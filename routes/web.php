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

// Register
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // Login
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/login', [SessionsController::class, 'store']);
});

// Admin Panel
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Posts
    Route::resource('posts', PostsController::class)
        ->middleware('permission:view posts');

    // Categories
    Route::resource('category', CategoryController::class)
        ->middleware('permission:view categories');

    Route::get('/categories/data', [CategoryController::class, 'data'])
        ->name('categories.data')
        ->middleware('permission:view categories');

    Route::get('/category/{category}/delete', [CategoryController::class, 'delete'])
        ->name('category.delete')
        ->middleware('permission:delete categories');

    // Users
    Route::resource('users', UsersController::class)
        ->middleware('permission:view users');

    // Roles
    Route::resource('roles', RolesPermissionsController::class)
        ->middleware('permission:view roles');

    Route::get('/roles/{role}/permissions', [RolesPermissionsController::class, 'getPermissions'])
        ->name('roles.permissions')
        ->middleware('permission:edit roles');

    Route::put('/roles/{role}/permissions', [RolesPermissionsController::class, 'updatePermissions'])
        ->name('roles.permissions.update')
        ->middleware('permission:edit roles');

    Route::get('/roles/{role}/delete', [RolesPermissionsController::class, 'destroyModal'])
        ->name('roles.delete')
        ->middleware('permission:delete roles');

    // Logout
    Route::post('/logout', [DashboardController::class, 'destroy'])->name('logout');
});
