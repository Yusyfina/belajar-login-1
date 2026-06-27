<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use Illuminate\Support\Facades\Route;

// =============================================
// Route publik (tanpa login)
// =============================================
Route::get('/', function () {
    return view('welcome');
});

// =============================================
// Route Dashboard 
// =============================================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'permission:view-dashboard'])
    ->name('dashboard');

// =============================================
// Route Admin 
// =============================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Halaman daftar user
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Halaman edit user
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');

    // Update data user
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    // Delete data user
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    // =============================================
    // Challenge 1 Route Role & Permission (CRUD Role)
    // =============================================
    // Halaman daftar role
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');

    // Halaman tambah role
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');

    // Simpan role baru
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');

    // Halaman edit role
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');

    // Update role (sync permission)
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');

    // Hapus role
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
});

// =============================================
// Route Profile (dari Breeze)
// =============================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

/*

// Cara 1: Middleware di route langsung
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Cara 2: Middleware di route group (lebih bersih)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
});

// Cara 3: Middleware di controller constructor
class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('auth')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }
}
*/

require __DIR__ . '/auth.php';
