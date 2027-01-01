<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\RolesPermissionsController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\Admin\CommentsController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\PostController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\FrontendCategoryController;
use App\Http\Controllers\Frontend\CommentController;

// Landing Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::controller(PostController::class)->group(function () {
    Route::get('/blog', 'index')
        ->name('frontend.posts');
    Route::get('/blog/{post}', 'show')
        ->name('frontend.post.show');
});
Route::get('/categories', [FrontendCategoryController::class, 'index'])
    ->name('frontend.categories');
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
        ->name('comments.store');
});
Route::get('/about', [AboutController::class, 'index'])
    ->name('about');
Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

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

    // Comments
    Route::resource('comments', CommentsController::class)
        ->middleware('permission:view comments');

    Route::get('/comments/{comment}/delete', [CommentsController::class, 'delete'])
        ->name('comments.delete')
        ->middleware('permission:delete comments');

    // Users
    Route::resource('users', UsersController::class)
        ->middleware('permission:view users');

    Route::get('/users/{user}/delete', [UsersController::class, 'delete'])
        ->name('users.delete')
        ->middleware('permission:delete users');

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
