<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\EsdClassController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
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

// Route::get('/', function () {
//     return view('welcome');
// });
// 🔹 Route halaman depan menampilkan 8 postingan terbaru
Route::get('/', [App\Http\Controllers\HomeController::class, 'welcome'])->name('welcome');

// 🔹 Route publik untuk ESD & Materi (bisa diakses tanpa login)
Route::get('/publicesd', [EsdClassController::class, 'publicIndex'])->name('esd.public.index');
Route::get('/publicesd/{slug}', [EsdClassController::class, 'publicShow'])->name('esd.public.show');

Route::get('/publicmateri', [MateriController::class, 'publicIndex'])->name('materi.public.index');
Route::get('/publicmateri/{slug}', [MateriController::class, 'publicShow'])->name('materi.public.show');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile.profile');
    Route::get('/profile', [ProfileController::class, 'profile'])->name('profile.profile');
    Route::get('/editprofile', [ProfileController::class, 'editprofile'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

});

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/user', [App\Http\Controllers\AdminController::class, 'user'])->name('admin.user');
    Route::get('/users/{id}', [AdminController::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [AdminController::class, 'destroy'])->name('users.destroy');
      Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');
    //materi
    Route::get('/admin/materi', [MateriController::class, 'index'])->name('admin.materi.index');
    Route::get('/admin/materi/create', [MateriController::class, 'create'])->name('admin.materi.create');
    Route::post('/admin/materi', [MateriController::class, 'store'])->name('admin.materi.store');
    Route::get('/admin/materi/{materi}', [MateriController::class, 'show'])->name('admin.materi.show');
    Route::get('/admin/materi/{materi}/edit', [MateriController::class, 'edit'])->name('admin.materi.edit');
    Route::put('/admin/materi/{materi}', [MateriController::class, 'update'])->name('admin.materi.update');
    Route::delete('/admin/materi/{materi}', [MateriController::class, 'destroy'])->name('admin.materi.destroy');
    //esd_class
    
Route::get('/admin/esd', [EsdClassController::class, 'index'])->name('admin.esd.index');
    Route::get('/admin/esd/{id}', [EsdClassController::class, 'show'])->name('admin.esd.show');
    Route::delete('/admin/esd/{id}', [EsdClassController::class, 'destroy'])->name('admin.esd.destroy');
});

// Author routes
Route::middleware(['auth', 'role:author'])->group(function () {
    Route::get('/author/dashboard', function () {
        return view('author.dashboard');
    })->name('author.dashboard');
        // Tampilkan daftar materi (index)
        Route::get('/author/materi', [MateriController::class, 'index'])->name('author.materi.index');
    Route::get('/author/materi/{materi}', [MateriController::class, 'show'])->name('author.materi.show');
    //esd_class author
    
Route::get('/author/esd', [EsdClassController::class, 'index'])->name('author.esd.index');
Route::get('esd-saya', [EsdClassController::class, 'myEsd'])->name('author.esd.mine');
Route::get('/author/esd/create', [EsdClassController::class, 'create'])->name('author.esd.create');
    Route::post('/author/esd', [EsdClassController::class, 'store'])->name('author.esd.store');
    Route::get('/author/esd/{id}', [EsdClassController::class, 'show'])->name('author.esd.show');
    Route::get('/author/esd/{id}/edit', [EsdClassController::class, 'edit'])->name('author.esd.edit');
    Route::put('/author/esd/{id}', [EsdClassController::class, 'update'])->name('author.esd.update');
    Route::delete('/author/esd/{id}', [EsdClassController::class, 'destroy'])->name('author.esd.destroy');


});
