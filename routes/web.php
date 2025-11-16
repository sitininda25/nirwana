<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartmentControllers;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\PhotoInteractionController;
use App\Http\Controllers\{
    ProfileController,
    SchoolProfileController,
    AddressController,
    CategoryController,
    DepartmentController,
    ExtracurricularController,
    EventController,
    PhotoController,
    ContactController,
    HomeController,
    AdminController,
    AdminUserController
};

// 🌸 Halaman Utama (Public)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jurusan/{slug}', [JurusanController::class, 'show'])->name('jurusan.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/galeri/{kategori}', [GaleriController::class, 'show'])->name('galeri.show');
// Canonical /berita URLs - redirect legacy /informasi to /berita
Route::redirect('/informasi', '/berita', 301);
Route::get('/informasi/{id}', function ($id) { return redirect()->route('berita.show', $id, 301); });

// Existing controller routes (keep for compatibility)
Route::get('/informasi', [InformasiController::class, 'index'])->name('informasi.index');
Route::get('/informasi/{id}', [InformasiController::class, 'show'])->name('informasi.show');

// Alias routes so public URL /berita also serves the same Informasi (Berita) pages
Route::get('/berita', [InformasiController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [InformasiController::class, 'show'])->name('berita.show');

// 🌙 Route Khusus yang hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {
    Route::resource('departments', DepartmentController::class);
Route::resource('extracurriculars', ExtracurricularController::class);
Route::resource('contacts', ContactController::class);
Route::resource('addresses', AddressController::class);
Route::resource('categories', CategoryController::class);

Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.public');
Route::get('/extracurriculars', [ExtracurricularController::class, 'index'])->name('extracurriculars.public');
Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.public');
Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.public');

    // Dashboard Admin + CRUD hanya untuk admin
    Route::middleware(\App\Http\Middleware\EnsureUserIsAdmin::class)->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

        // ✨ CRUD (Kelola Data)
        Route::resource('profiles', ProfileController::class);
        Route::resource('school-profiles', SchoolProfileController::class);
        // Clear individual sections (logo, banner, description, vision, mission, principal_photo...)
        Route::post('school-profiles/{profile}/clear', [SchoolProfileController::class, 'clearSection'])->name('school-profiles.clear');
        Route::resource('addresses', AddressController::class);
        Route::resource('categories', CategoryController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('extracurriculars', ExtracurricularController::class);
        Route::resource('events', EventController::class);
        Route::resource('photos', PhotoController::class);
        Route::resource('contacts', ContactController::class);
        
    // Management Admin users
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
    Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{id}', [AdminUserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        
        // Admin: Kelola Berita (Informasi)
        Route::get('/admin/berita', function () {
            $beritas = \App\Models\Informasi::orderBy('id', 'desc')->get();
            return view('admin.berita.index', compact('beritas'));
        })->name('admin.berita.index');

        // Admin routes for Berita (alias to Informasi controller actions)
        Route::get('/admin/berita/create', [InformasiController::class, 'create'])->name('berita.create');
        Route::post('/admin/berita/store', [InformasiController::class, 'store'])->name('berita.store');
        Route::get('/admin/berita/{id}/edit', [InformasiController::class, 'edit'])->name('berita.edit');
        Route::put('/admin/berita/{id}', [InformasiController::class, 'update'])->name('berita.update');
        Route::delete('/admin/berita/{id}', [InformasiController::class, 'destroy'])->name('berita.destroy');
    });

    // 🧑‍💼 Profile (untuk semua user yang login)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware(['auth'])->group(function () {
    Route::get('/admin/informasi/create', [InformasiController::class, 'create'])->name('informasi.create');
    Route::post('/admin/informasi/store', [InformasiController::class, 'store'])->name('informasi.store');
    Route::get('/admin/informasi/{id}/edit', [InformasiController::class, 'edit'])->name('informasi.edit');
    Route::put('/admin/informasi/{id}', [InformasiController::class, 'update'])->name('informasi.update');
    Route::delete('/admin/informasi/{id}', [InformasiController::class, 'destroy'])->name('informasi.destroy');
    });

  // 🌸 Halaman Galeri Ekstrakurikuler (Public)
Route::get('/galeri/ekstrakurikuler', function () {
    return view('galeri.ekstrakurikuler');
})->name('galeri.ekstrakurikuler');

});

// 🌼 Auth Routes (Bawaan Laravel Breeze)
require __DIR__.'/auth.php';
