<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminBlogController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [PageController::class, 'about'])->name('about');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Portfolio
Route::get('/portfolio', [PortfolioController::class, 'index'])
    ->name('portfolio');

Route::get('/portfolio/create', [PortfolioController::class, 'create'])
    ->name('portfolio.create');

Route::post('/portfolio', [PortfolioController::class, 'store'])
    ->name('portfolio.store');

Route::get('/portfolio/{portfolio}/edit', [PortfolioController::class, 'edit'])
    ->name('portfolio.edit');

Route::put('/portfolio/{portfolio}', [PortfolioController::class, 'update'])
    ->name('portfolio.update');

Route::delete('/portfolio/{portfolio}', [PortfolioController::class, 'destroy'])
    ->name('portfolio.destroy');

// Public Blog
Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog');

Route::post('/blog/{slug}/comments', [BlogController::class, 'storeComment'])
    ->name('blog.comments.store');

Route::get('/blog/{slug}', [BlogController::class, 'show'])
    ->name('blog.show');

// Admin Blog Management (CRUD)
Route::get('/admin/blog', [AdminBlogController::class, 'index'])
    ->name('admin.blog');

Route::get('/admin/blog/create', [AdminBlogController::class, 'create'])
    ->name('admin.blog.create');

Route::post('/admin/blog', [AdminBlogController::class, 'store'])
    ->name('admin.blog.store');

Route::get('/admin/blog/{blog}/edit', [AdminBlogController::class, 'edit'])
    ->name('admin.blog.edit');

Route::put('/admin/blog/{blog}', [AdminBlogController::class, 'update'])
    ->name('admin.blog.update');

Route::delete('/admin/blog/{blog}', [AdminBlogController::class, 'destroy'])
    ->name('admin.blog.destroy');