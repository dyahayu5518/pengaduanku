<?php

use Illuminate\Support\Facades\Route;

// ================= CONTROLLERS =================
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaPengaduanController;
use App\Http\Controllers\AdminPengaduanController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminStatistikController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminPengaturanController;

/*
|--------------------------------------------------------------------------
| DEFAULT REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerPost'])->name('register.post');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 
// logout POST = lebih aman

/*
|--------------------------------------------------------------------------
| SISWA AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {

        // ===== PENGADUAN SISWA =====
        Route::get('/pengaduan', [SiswaPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/create', [SiswaPengaduanController::class, 'create'])
            ->name('pengaduan.create');

        Route::post('/pengaduan', [SiswaPengaduanController::class, 'store'])
            ->name('pengaduan.store');        

        Route::get('/pengaduan/{id}', [SiswaPengaduanController::class, 'show'])
            ->name('pengaduan.show');

        Route::delete('/pengaduan/{id}', [SiswaPengaduanController::class, 'destroy'])
            ->name('pengaduan.destroy');
    });

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['loginManual', 'roleManual:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ================= DASHBOARD =================
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // ================= STATISTIK =================
        Route::get('/statistik', [AdminStatistikController::class, 'index'])
            ->name('statistik.index');

        // ================= PENGADUAN =================
        Route::get('/pengaduan', [AdminPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/pengaduan/{id}', [AdminPengaduanController::class, 'show'])
            ->name('pengaduan.show');

        Route::put('/pengaduan/{id}', [AdminPengaduanController::class, 'update'])
            ->name('pengaduan.update');

        Route::delete('/pengaduan/{id}', [AdminPengaduanController::class, 'destroy'])
            ->name('pengaduan.destroy');

        // ================= USER / SISWA =================
        Route::get('/user', [AdminUserController::class, 'index'])
            ->name('user.index');

        Route::get('/user/create', [AdminUserController::class, 'create'])
            ->name('user.create');

        Route::post('/user', [AdminUserController::class, 'store'])
            ->name('user.store');

        Route::get('/user/{id}/edit', [AdminUserController::class, 'edit'])
            ->name('user.edit');

        Route::put('/user/{id}', [AdminUserController::class, 'update'])
            ->name('user.update');

        Route::delete('/user/{id}', [AdminUserController::class, 'destroy'])
            ->name('user.destroy');

        // ================= PENGATURAN =================
        Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])
            ->name('pengaturan.index');
    });
