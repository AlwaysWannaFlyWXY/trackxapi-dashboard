<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CmsAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourceController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', '/dashboard');
Route::get('/login', [CmsAuthController::class, 'create'])->name('cms.login');
Route::post('/login', [CmsAuthController::class, 'store'])->name('cms.login.store');

Route::middleware('cms.auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [CmsAuthController::class, 'destroy'])->name('cms.logout');
    Route::get('/resources/{resource}', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/resources/{resource}/create', [ResourceController::class, 'create'])->name('resources.create');
    Route::post('/resources/{resource}', [ResourceController::class, 'store'])->name('resources.store');
    Route::get('/resources/{resource}/{id}/edit', [ResourceController::class, 'edit'])->name('resources.edit');
    Route::patch('/resources/{resource}/{id}', [ResourceController::class, 'update'])->name('resources.update');
    Route::delete('/resources/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');
});
