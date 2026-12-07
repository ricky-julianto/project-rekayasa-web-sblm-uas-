<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', [MahasiswaController::class, 'index']);
Route::get('/project', [ProjectController::class, 'index'])
    ->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])
    ->name('project.show');
Route::get('/contact', function () {
    return view('page.contact');
});

Route::post('/contact', function () {
    return back()->with('success', 'Pesan telah dikirim!');
})->name('contact.send');
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::resource('company-profiles', CompanyProfileController::class) ->except(['show']);
       
    Route::delete('/products/delete-by-keyword', [ProductController::class, 'destroyByKeyword'])
        ->name('products.destroyByKeyword');
    Route::resource('products', ProductController::class) ->except(['show']);
       

    Route::resource('galleries', GalleryController::class)->except(['show']);
        
    Route::resource('articles', ArticleController::class)->except(['show']);

Route::get('/reports/products', [ProductReportController::class, 'download'])
    ->name('reports.products.download');
});
