<?php

use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PpdbController;
use Illuminate\Support\Facades\Route;

$school = fn () => config('school');

Route::get('/', HomeController::class)->name('home');
Route::view('/profil', 'profil')->name('profile');
Route::get('/akademik', [AcademicController::class, 'index'])->name('academic');
Route::get('/akademik/{slug}', [AcademicController::class, 'show'])->name('academic.show');
Route::get('/prestasi', [AchievementController::class, 'index'])->name('achievements');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');
Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');
Route::post('/ppdb', [PpdbController::class, 'store'])->name('ppdb.store');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/kategori/{category:slug}', [NewsController::class, 'index'])->name('news.category');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/agenda', [EventController::class, 'index'])->name('events.index');
Route::get('/agenda/{slug}', [EventController::class, 'show'])->name('events.show');
