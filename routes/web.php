<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/hizmetler', function () {
    return view('pages.services');
})->name('services');

Route::get('/hakkimizda', function () {
    return view('pages.about');
})->name('about');

use App\Http\Controllers\GalleryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Session;

Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery');
Route::post('/galeri/{id}/yorum', [CommentController::class, 'store'])->name('comments.store');

// Admin Routes
Route::get('/admin', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin', [AdminController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::get('/iletisim', function () {
    return view('pages.contact');
})->name('contact');

use App\Models\Faq;
Route::get('/sss', function () {
    $faqs = Faq::latest()->get();
    return view('pages.faq', compact('faqs'));
})->name('faq');

Route::post('/sss/soru', [AdminController::class, 'storeUserQuestion'])->name('faq.question.store');

Route::middleware('admin.auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('/photo/upload', [AdminController::class, 'uploadPhoto'])->name('admin.photo.upload');
    Route::delete('/photo/{id}', [AdminController::class, 'deletePhoto'])->name('admin.photo.delete');
    Route::post('/service', [AdminController::class, 'storeService'])->name('admin.service.store');
    Route::delete('/service/{id}', [AdminController::class, 'deleteService'])->name('admin.service.delete');
    Route::post('/comment/{id}/approve', [AdminController::class, 'approveComment'])->name('admin.comment.approve');
    Route::delete('/comment/{id}/delete', [AdminController::class, 'deleteComment'])->name('admin.comment.delete');
    Route::post('/faq', [AdminController::class, 'storeFaq'])->name('admin.faq.store');
    Route::put('/faq/{id}', [AdminController::class, 'updateFaq'])->name('admin.faq.update');
    Route::delete('/faq/{id}', [AdminController::class, 'deleteFaq'])->name('admin.faq.delete');
    Route::post('/user-question/{id}/read', [AdminController::class, 'markQuestionRead'])->name('admin.question.read');
    Route::delete('/user-question/{id}', [AdminController::class, 'deleteUserQuestion'])->name('admin.question.delete');
});
