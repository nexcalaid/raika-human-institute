<?php

use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\LearningController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/akademi', [PublicController::class, 'akademi'])->name('akademi');
Route::get('/detail-kelas/{slug?}', [PublicController::class, 'detailKelas'])->name('detail.kelas');
Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
Route::get('/detail-berita/{slug?}', [PublicController::class, 'detailBerita'])->name('detail.berita');
Route::post('/berita/{article}/komentar', [PublicController::class, 'storeArticleComment'])->middleware('auth')->name('berita.comment');
Route::get('/tentang-kami', [PublicController::class, 'tentangKami'])->name('tentang.kami');

// Community Public & Authenticated Routes
Route::get('/komunitas', [CommunityController::class, 'index'])->name('komunitas');
Route::get('/detail-postingan/{id?}', [CommunityController::class, 'show'])->name('detail.postingan');

Route::middleware('auth')->group(function () {
    Route::post('/komunitas', [CommunityController::class, 'store'])->name('komunitas.store');
    Route::post('/komunitas/{post}/komentar', [CommunityController::class, 'storeComment'])->name('komunitas.comment');
    Route::post('/komunitas/{post}/like', [CommunityController::class, 'toggleLike'])->name('komunitas.like');
    Route::post('/komunitas/{post}/terjawab', [CommunityController::class, 'markAnswered'])->name('komunitas.answered');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/lupa-password', [AuthController::class, 'showForgotPassword'])->name('lupa.password');
    Route::post('/lupa-password', [AuthController::class, 'sendResetLink'])->name('lupa.password.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Member Routes (Authenticated)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard-member', [MemberDashboardController::class, 'index'])->name('dashboard.member');
    Route::get('/profil-member', [MemberDashboardController::class, 'profil'])->name('profil.member');
    Route::put('/profil-member', [MemberDashboardController::class, 'updateProfil'])->name('profil.member.update');
    Route::put('/profil-member/password', [MemberDashboardController::class, 'updatePassword'])->name('profil.member.password');
    Route::get('/pesan-member', [MemberDashboardController::class, 'pesanNotifikasi'])->name('pesan.member');
    Route::post('/pesan-member', [MemberDashboardController::class, 'sendMessage'])->name('pesan.member.send');
    Route::post('/notifikasi/baca-semua', [MemberDashboardController::class, 'markNotificationsRead'])->name('notifikasi.read');

    Route::get('/belajar/{slug?}', [LearningController::class, 'show'])->name('belajar');
    Route::get('/detail-pembelajaran/{slug?}', [LearningController::class, 'show'])->name('detail.pembelajaran');
    Route::post('/belajar/modul/{module}/selesai', [LearningController::class, 'completeModule'])->name('modul.selesai');

    // Checkout & Payment
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/voucher', [CheckoutController::class, 'validateVoucher'])->name('checkout.voucher');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/pembayaran-berhasil', [CheckoutController::class, 'success'])->name('pembayaran.berhasil');
    Route::get('/pembayaran-gagal', [CheckoutController::class, 'failed'])->name('pembayaran.gagal');
});

// Midtrans Webhook (CSRF exempted in bootstrap/app.php)
Route::post('/midtrans/callback', [MidtransWebhookController::class, 'handle'])->name('midtrans.callback');

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard-admin', [AdminDashboardController::class, 'index'])->name('dashboard.admin');
    Route::get('/admin/rekap-keuangan', [AdminFinanceController::class, 'index'])->name('admin.rekap.keuangan');
    Route::get('/admin/akademi', [AdminCourseController::class, 'index'])->name('admin.akademi');
    Route::post('/admin/akademi', [AdminCourseController::class, 'store'])->name('admin.akademi.store');
    Route::put('/admin/akademi/{course}', [AdminCourseController::class, 'update'])->name('admin.akademi.update');
    Route::delete('/admin/akademi/{course}', [AdminCourseController::class, 'destroy'])->name('admin.akademi.destroy');

    Route::get('/admin/konten', [AdminContentController::class, 'index'])->name('admin.konten');
    Route::post('/admin/konten/artikel', [AdminContentController::class, 'storeArticle'])->name('admin.artikel.store');
    Route::delete('/admin/konten/artikel/{article}', [AdminContentController::class, 'destroyArticle'])->name('admin.artikel.destroy');
    Route::delete('/admin/konten/post/{post}', [AdminContentController::class, 'destroyPost'])->name('admin.post.destroy');

    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/balas', [AdminUserController::class, 'replyMessage'])->name('admin.users.reply');
});
