<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PublicController;

// Public routes
Route::get('/', [PublicController::class, 'indexPublic'])->name('public.index');
Route::get('/public/{berita}', [PublicController::class, 'show'])->name('public.show');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');


// Admin routes
Route::middleware('auth')->group(function () {
Route::get('/index', [HomeController::class, 'index'])->name('admin.index');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Kategori routes
Route::get('/kategori', [KategoriController::class, 'kategori'])->name('admin.kategori');
Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategoris.update');

// Tag routes
Route::get('/tag', [TagController::class, 'tag'])->name('admin.tag');
Route::delete('/tag/{tag}', [TagController::class, 'destroy'])->name('tag.destroy');
Route::get('/tag/create', [TagController::class, 'create'])->name('tags.create');
Route::post('/tag', [TagController::class, 'store'])->name('tag.store');
Route::get('/tag/{tag}/edit', [TagController::class, 'edit'])->name('tags.edit');
Route::put('/tag/{tag}', [TagController::class, 'update'])->name('tags.update');
});

// Berita routes
Route::get('/berita', [BeritaController::class, 'berita'])->name('admin.berita');
Route::delete('/berita/{berita}', [BeritaController::class, 'destroy'])->name('beritas.destroy');
Route::get('/berita/create', [BeritaController::class, 'create'])->name('beritas.create');
Route::post('/berita', [BeritaController::class, 'store'])->name('beritas.store');
Route::get('/berita/{berita}/edit', [BeritaController::class, 'edit'])->name('beritas.edit');
Route::put('/berita/{berita}', [BeritaController::class, 'update'])->name('beritas.update');
Route::get('/berita/{berita}', [BeritaController::class, 'show'])->name('beritas.show');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate']);
});

// Untuk Buat Password/Ngehash Password route
Route::get('/hash', function () {
    return view('hash');
});
