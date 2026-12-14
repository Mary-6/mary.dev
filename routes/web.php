<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminResourceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/projects/{project}', [HomeController::class, 'showProject'])->name('projects.show');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/cv/download', [HomeController::class, 'downloadCv'])->name('cv.download');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [AdminController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/messages', [AdminController::class, 'messages'])->name('messages');
    Route::patch('/messages/{message}/read', [AdminController::class, 'markMessageRead'])->name('messages.read');
    Route::delete('/messages/{message}', [AdminController::class, 'destroyMessage'])->name('messages.destroy');

    Route::get('/{resource}', [AdminResourceController::class, 'index'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.index');
    Route::get('/{resource}/create', [AdminResourceController::class, 'create'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.create');
    Route::post('/{resource}', [AdminResourceController::class, 'store'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.store');
    Route::get('/{resource}/{id}/edit', [AdminResourceController::class, 'edit'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.edit');
    Route::put('/{resource}/{id}', [AdminResourceController::class, 'update'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.update');
    Route::delete('/{resource}/{id}', [AdminResourceController::class, 'destroy'])->whereIn('resource', ['projects', 'experiences', 'skills', 'education', 'services', 'activities'])->name('resource.destroy');
});
