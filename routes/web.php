<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ClosingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\ReviewController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Pembeli
Route::get('/', [OrderController::class, 'index'])->name('home');
Route::get('/pesanan-saya', [OrderController::class, 'mine'])->name('orders.mine');
Route::post('/pesan', [OrderController::class, 'store'])->name('order.store');
Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('order.show');
Route::post('/pesanan/{order}/bukti', [OrderController::class, 'proof'])->name('order.proof');

Route::get('/pesanan/{order}/chat', [ChatController::class, 'buyerIndex'])->name('order.chat');
Route::post('/pesanan/{order}/chat', [ChatController::class, 'buyerStore'])->middleware('throttle:30,1');

Route::post('/lacak', [OrderController::class, 'track'])->middleware('throttle:10,1')->name('order.track');
Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('order.cancel');

// Ulasan & akun pelanggan
Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews');
Route::post('/ulasan', [ReviewController::class, 'store'])->middleware('throttle:5,1')->name('reviews.store');
Route::post('/daftar', [ReviewController::class, 'register'])->middleware('throttle:5,1')->name('customer.register');
Route::post('/masuk', [ReviewController::class, 'login'])->middleware('throttle:5,1')->name('customer.login');
Route::post('/lupa-password', [ReviewController::class, 'resetPassword'])->middleware('throttle:5,1')->name('customer.reset');
Route::post('/pertanyaan-keamanan', [ReviewController::class, 'saveQuestion'])->middleware('throttle:5,1')->name('customer.question');
Route::post('/keluar', [ReviewController::class, 'logout'])->name('customer.logout');

// Foto ulasan & photobooth
Route::get('/ulasan/{review}/foto', [ReviewController::class, 'photo'])->name('reviews.photo');
Route::get('/photobooth', [PhotoboothController::class, 'index'])->name('photobooth');
Route::post('/photobooth/kirim', [PhotoboothController::class, 'send'])->middleware('throttle:5,1')->name('photobooth.send');

// Admin
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->middleware('throttle:5,1');

Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::patch('/pesanan/{order}', [AdminController::class, 'updateOrder'])->name('order.update');
    Route::get('/pesanan/{order}/bukti', [AdminController::class, 'proof'])->name('order.proof');
    Route::get('/pesanan/{order}', [ChatController::class, 'adminShow'])->name('order.detail');
    Route::get('/pesanan/{order}/chat', [ChatController::class, 'adminIndex'])->name('chat');
    Route::post('/pesanan/{order}/chat', [ChatController::class, 'adminStore']);
    Route::post('/gambar/{type}', [AdminController::class, 'uploadImage'])->whereIn('type', ['logo', 'qris'])->name('image');
    Route::get('/notif', [AdminController::class, 'notifications'])->name('notif');
    Route::get('/export', [AdminController::class, 'export'])->name('export');
    Route::post('/pesanan/{order}/tolak', [AdminController::class, 'rejectProof'])->name('order.reject');
    Route::get('/pesanan/{order}/struk', [AdminController::class, 'receipt'])->name('receipt');
    Route::post('/pengaturan', [AdminController::class, 'saveSettings'])->name('settings');
    Route::patch('/menu/{product}/stok', [AdminController::class, 'toggleProduct'])->name('product.toggle');
    Route::get('/closing', [ClosingController::class, 'index'])->name('closing');
    Route::get('/closing/cetak', [ClosingController::class, 'print'])->name('closing.print');
    Route::post('/closing', [ClosingController::class, 'store'])->name('closing.store');
    Route::post('/custom', [AdminController::class, 'storeOption'])->name('option.store');
    Route::put('/custom/{option}', [AdminController::class, 'updateOption'])->name('option.update');
    Route::patch('/custom/{option}/stok', [AdminController::class, 'toggleOption'])->name('option.toggle');
    Route::delete('/custom/{option}', [AdminController::class, 'destroyOption'])->name('option.destroy');
    Route::patch('/ulasan/{review}', [AdminController::class, 'replyReview'])->name('review.reply');
    Route::patch('/ulasan/{review}/sembunyi', [AdminController::class, 'toggleReview'])->name('review.toggle');
    Route::post('/pelanggan/{customer}/reset', [AdminController::class, 'resetCustomer'])->name('customer.reset');
    Route::post('/menu', [AdminController::class, 'storeProduct'])->name('product.store');
    Route::put('/menu/{product}', [AdminController::class, 'updateProduct'])->name('product.update');
    Route::delete('/menu/{product}', [AdminController::class, 'destroyProduct'])->name('product.destroy');
    Route::get('/photobooth', [PhotoboothController::class, 'admin'])->name('photobooth');
    Route::post('/photobooth', [PhotoboothController::class, 'store'])->name('photobooth.store');
    Route::put('/photobooth/{template}', [PhotoboothController::class, 'update'])->name('photobooth.update');
    Route::patch('/photobooth/{template}/aktif', [PhotoboothController::class, 'toggle'])->name('photobooth.toggle');
    Route::delete('/photobooth/{template}', [PhotoboothController::class, 'destroy'])->name('photobooth.destroy');
    Route::get('/photobooth/foto/{photo}', [PhotoboothController::class, 'photo'])->name('photobooth.photo');
    Route::delete('/photobooth/foto/{photo}', [PhotoboothController::class, 'destroyPhoto'])->name('photobooth.photo.destroy');
});
