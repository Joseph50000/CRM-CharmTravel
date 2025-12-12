<?php

use App\Http\Controllers\ComponentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
});
//Components
Route::get('/components/kanban', [ComponentController::class, 'kanban'])->name('components.kanban');
Route::get('/components/gallery', [ComponentController::class, 'gallery'])->name('components.gallery');

//Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

//Auth
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.post');

Route::get('/password/reset', [AuthController::class, 'resetPassword'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.reset.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//Pages
//-- Invoices
Route::get('/pages/invoice/add', [InvoiceController::class, 'addInvoice'])->name('pages.invoice.add');
Route::get('/pages/invoice/list', [InvoiceController::class, 'listInvoice'])->name('pages.invoice.list');
Route::get('/pages/invoice/edit', [InvoiceController::class, 'editInvoice'])->name('pages.invoice.edit');
Route::get('/pages/invoice/show', [InvoiceController::class, 'showInvoice'])->name('pages.invoice.show');

//-- Users
Route::get('/pages/users/add', [UserController::class, 'addUser'])->name('pages.user.add');
Route::get('/pages/users/list', [UserController::class, 'listUser'])->name('pages.user.list');
Route::get('/pages/users/grid', [UserController::class, 'gridUser'])->name('pages.user.grid');
Route::get('/pages/users/show', [UserController::class, 'showUser'])->name('pages.user.show');

//-- Errors
Route::get('/pages/errors/404', function () {
    return view('pages.errors.404');
})->name('pages.errors.404');
