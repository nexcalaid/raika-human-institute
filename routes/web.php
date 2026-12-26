<?php

use App\Http\Controllers\Admin\ContentController as AdminContentController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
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
    Route::get('/kelas-saya', [MemberDashboardController::class, 'courses'])->name('member.courses');
    Route::get('/langganan-saya', [MemberDashboardController::class, 'subscriptions'])->name('member.subscriptions');
    Route::get('/profil-member', [MemberDashboardController::class, 'profil'])->name('profil.member');
    Route::put('/profil-member', [MemberDashboardController::class, 'updateProfil'])->name('profil.member.update');
    Route::put('/profil-member/password', [MemberDashboardController::class, 'updatePassword'])->name('profil.member.password');
    Route::get('/pesan-member', [MemberDashboardController::class, 'pesanNotifikasi'])->name('member.messages');
    Route::post('/pesan-member', [MemberDashboardController::class, 'sendMessage'])->name('pesan.member.send');
    Route::get('/notifikasi', [MemberDashboardController::class, 'notifications'])->name('member.notifications');
    Route::post('/notifikasi/{notification}/baca', [MemberDashboardController::class, 'markNotificationRead'])->name('notifikasi.read.single');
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

    // Akademi Standalone
    Route::get('/admin/akademi/paket-permanen', [AdminCourseController::class, 'permanen'])->name('admin.akademi.permanen');
    Route::get('/admin/akademi/paket-berlangganan', [AdminCourseController::class, 'bulanan'])->name('admin.akademi.bulanan');
    Route::get('/admin/akademi/data-pembelian', [AdminCourseController::class, 'purchases'])->name('admin.akademi.pembelian');
    Route::get('/admin/akademi/data-langganan', [AdminCourseController::class, 'subscriptions'])->name('admin.akademi.langganan');
    Route::get('/admin/akademi/create', [AdminCourseController::class, 'create'])->name('admin.akademi.create');
    Route::post('/admin/akademi', [AdminCourseController::class, 'store'])->name('admin.akademi.store');
    Route::get('/admin/akademi/{course}/edit', [AdminCourseController::class, 'edit'])->name('admin.akademi.edit');
    Route::put('/admin/akademi/{course}', [AdminCourseController::class, 'update'])->name('admin.akademi.update');
    Route::delete('/admin/akademi/{course}', [AdminCourseController::class, 'destroy'])->name('admin.akademi.destroy');

    // Modul Kelas Standalone
    Route::get('/admin/akademi/{course}/modul', [AdminCourseController::class, 'modules'])->name('admin.akademi.modul');
    Route::get('/admin/akademi/{course}/modul/create', [AdminCourseController::class, 'createModule'])->name('admin.akademi.modul.create');
    Route::post('/admin/akademi/{course}/modul', [AdminCourseController::class, 'storeModule'])->name('admin.akademi.modul.store');
    Route::get('/admin/akademi/{course}/modul/{module}/edit', [AdminCourseController::class, 'editModule'])->name('admin.akademi.modul.edit');
    Route::put('/admin/akademi/{course}/modul/{module}', [AdminCourseController::class, 'updateModule'])->name('admin.akademi.modul.update');
    Route::delete('/admin/akademi/{course}/modul/{module}', [AdminCourseController::class, 'destroyModule'])->name('admin.akademi.modul.destroy');

    // Komunitas & Berita Standalone
    Route::get('/admin/komunitas', [AdminContentController::class, 'komunitas'])->name('admin.komunitas');
    Route::post('/admin/komunitas/{post}/terjawab', [AdminContentController::class, 'toggleAnswered'])->name('admin.komunitas.answered');
    Route::delete('/admin/komunitas/{post}', [AdminContentController::class, 'destroyPost'])->name('admin.post.destroy');

    Route::get('/admin/berita', [AdminContentController::class, 'berita'])->name('admin.berita');
    Route::get('/admin/berita/create', [AdminContentController::class, 'createArticle'])->name('admin.berita.create');
    Route::post('/admin/berita', [AdminContentController::class, 'storeArticle'])->name('admin.artikel.store');
    Route::get('/admin/berita/{article}/edit', [AdminContentController::class, 'editArticle'])->name('admin.berita.edit');
    Route::put('/admin/berita/{article}', [AdminContentController::class, 'updateArticle'])->name('admin.berita.update');
    Route::delete('/admin/berita/{article}', [AdminContentController::class, 'destroyArticle'])->name('admin.artikel.destroy');

    // Data User & Pesan Anggota Standalone
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::get('/admin/pesan', [AdminMessageController::class, 'index'])->name('admin.messages.index');
    Route::post('/admin/pesan', [AdminMessageController::class, 'store'])->name('admin.messages.store');
});
