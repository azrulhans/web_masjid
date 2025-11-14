<?php

use App\Http\Controllers\DashboardController\BeritaController;
use App\Http\Controllers\DashboardController\JadwalController;
use App\Http\Controllers\DashboardController\KalenderController;
use App\Http\Controllers\DashboardController\PengajarController;
use App\Http\Controllers\DashboardController\UstadzController;
use App\Http\Controllers\LandingPagesController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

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


Route::get('/', [LandingPagesController::class, 'index'])->name('home');
Route::get('/halaman-profile', [LandingPagesController::class, 'profile'])->name('halaman-profile');
Route::get('/halaman-informasi-berita', [LandingPagesController::class, 'berita'])->name('halaman-berita');
Route::get('/halaman-informasi-berita/{id}', [LandingPagesController::class, 'show'])->name('halaman-berita-show');
Route::get('/halaman-kajian_umum', [LandingPagesController::class, 'kajian_umum'])->name('halaman-kajian_umum');
Route::get('/halaman-kajian_muslimat', [LandingPagesController::class, 'kajian_muslimat'])->name('halaman-kajian_muslimat');
Route::get('/halaman-ngaji_sambil_ngopi', [LandingPagesController::class, 'ngopi'])->name('halaman-ngopi');
Route::get('/halaman-kegiatan_cbq', [LandingPagesController::class, 'cbq'])->name('halaman-kegiatan_cbq');
Route::get('/halaman-kegiatan_mahad', [LandingPagesController::class, 'mahad'])->name('halaman-kegiatan_mahad');
Route::get('/halaman-kontak', [LandingPagesController::class, 'kontak'])->name('halaman-kontak');
Route::post('/halaman-kontak-email', [LandingPagesController::class, 'sendMessage'])->name('halaman-kontak-email');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    #manajemen ustadz
    Route::get('/admin/data_ustadz', [UstadzController::class, 'index'])->name('data_ustadz');
    Route::post('/admin/ustadz_store', [UstadzController::class, 'store'])->name('ustadz.store');
    Route::put('/admin/ustadz/edit/{id}', [UstadzController::class, 'update'])->name('ustadz.update');
    Route::delete('/admin/ustadz/delete/{id}', [UstadzController::class, 'destroy'])->name('ustadz.destroy');
    
    #manajemen pengajar kajian muslimah
    Route::get('/admin/data-pengajar', [PengajarController::class, 'index'])->name('data_pengajar');
    Route::post('/admin/data-pengajar', [PengajarController::class, 'store'])->name('pengajar.store');
    Route::put('/admin/data-pengajar/{id}', [PengajarController::class, 'update'])->name('pengajar.update');
    Route::delete('/admin/data-pengajar/{id}', [PengajarController::class, 'destroy'])->name('pengajar.destroy');
    
    #jadwal_kajian
    Route::get('/admin/jadwal-kajian', [JadwalController::class, 'index'])->name('jadwal_kajian.index');
    Route::post('/admin/jadwal-kajian', [JadwalController::class, 'store'])->name('jadwal_kajian.store');
    Route::put('/admin/jadwal-kajian/{id}', [JadwalController::class, 'update'])->name('jadwal_kajian.update');
    Route::delete('/admin/jadwal-kajian/{id}', [JadwalController::class, 'destroy'])->name('jadwal_kajian.destroy');
    
    #kalender_kajian
    Route::get('/admin/kalender',[KalenderController::class,'index'])->name('kalender');
    Route::post('/admin/kalender/store',[KalenderController::class,'store'])->name('kalender.store');
    Route::put('/admin/kalender/update/{id}', [KalenderController::class, 'update'])->name('kalender.update');
    Route::delete('/admin/kalender/delete/{id}', [KalenderController::class, 'destroy'])->name('kalender.destroy');

    #data_berita
    Route::get('/admin/data_berita', [BeritaController::class, 'index'])->name('data_berita');
    Route::get('/admin/data_berita/create', [BeritaController::class, 'create'])->name('data_berita.create');
    Route::post('/berita/store', [BeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{id}/edit', [BeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{id}', [BeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{id}', [BeritaController::class, 'destroy'])->name('berita.destroy');
    #akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';