<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FounderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminProductController;
use App\Http\Middleware\AdminOnly;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('pages.product');

Route::get('/founders', [FounderController::class, 'index'])->name('pages.founder');

// ===== Login =====
// GET menampilkan form, POST mengirim email & password (maks 5x percobaan per menit)
Route::view('/login', 'auth.login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// ===== Khusus admin: harus login (auth) DAN role admin (AdminOnly) =====
Route::middleware(['auth', AdminOnly::class])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ===== Kelola Produk (CRUD) =====
    Route::get('/admin/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/admin/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/admin/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/admin/products/{product}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/admin/products/{product}', [AdminProductController::class, 'update'])->name('admin.products.update');
    // {product} = Route Model Binding: Laravel otomatis mencari Product berdasarkan id di URL
    Route::delete('/admin/products/{product}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');
});
