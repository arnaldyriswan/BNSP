
<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ExportController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login',         [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',        [AuthController::class, 'login']);
Route::get('/register',      [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',     [AuthController::class, 'register']);
Route::post('/logout',       [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    // Home route - handle di controller dengan role-based redirect
    Route::get('/',                   [ProdukController::class, 'home'])->name('home');

    // Admin routes
    Route::get('/produk',             [ProdukController::class, 'index'])->name('produk.index');
    Route::post('/produk',            [ProdukController::class, 'store'])->name('produk.store');
    Route::get('/produk/{id}',        [ProdukController::class, 'show'])->name('produk.show');
    Route::put('/produk/{id}',        [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{id}',     [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('/export/{format}',    [ExportController::class, 'export'])->name('export');

    // User routes - Katalog (read-only)
    Route::get('/katalog',            [ProdukController::class, 'katalog'])->name('katalog.index');
    Route::get('/katalog/api',        [ProdukController::class, 'katalog']);
    Route::get('/katalog/{id}',       [ProdukController::class, 'showKatalog'])->name('katalog.show');
});
