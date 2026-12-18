<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ExtracurricularController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// Unduh berkas backup (hanya admin yang login; divalidasi di controller).
Route::get('/admin/backup/{name}/unduh', [BackupController::class, 'download'])
    ->middleware('auth')
    ->name('backup.download');

Route::get('/', HomeController::class)->name('home');

// Profil
Route::get('/sambutan', [PageController::class, 'greeting'])->name('greeting');
Route::get('/halaman/{page:slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/guru-staf', TeacherController::class)->name('teachers.index');
Route::get('/fasilitas', FacilityController::class)->name('facilities.index');

// Informasi
Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/kategori/{category:slug}', [PostController::class, 'category'])->name('posts.category');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');
Route::get('/agenda', [EventController::class, 'index'])->name('events.index');
Route::get('/agenda/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/galeri', [AlbumController::class, 'index'])->name('albums.index');
Route::get('/galeri/{album:slug}', [AlbumController::class, 'show'])->name('albums.show');

// Akademik & kesiswaan
Route::get('/prestasi', AchievementController::class)->name('achievements.index');
Route::get('/ekstrakurikuler', [ExtracurricularController::class, 'index'])->name('extracurriculars.index');
Route::get('/ekstrakurikuler/{extracurricular:slug}', [ExtracurricularController::class, 'show'])->name('extracurriculars.show');
Route::get('/unduhan', [DownloadController::class, 'index'])->name('downloads.index');
Route::get('/unduhan/{download}', [DownloadController::class, 'download'])->name('downloads.file');

// Kontak & lainnya
Route::get('/kontak', [ContactController::class, 'show'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->middleware('throttle:contact')->name('contact.store');
Route::get('/cari', SearchController::class)->middleware('throttle:search')->name('search');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
