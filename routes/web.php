<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\StockInController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', function () {
    return redirect()->route('pos.index');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Fallback route for serving uploaded product images if public/storage symlink is absent
Route::get('/storage/products/{filename}', function (string $filename) {
    $safeName = basename($filename);
    $path = 'products/'.$safeName;

    if (! Storage::disk('public')->exists($path)) {
        abort(404);
    }

    return Storage::disk('public')->response($path);
})->where('filename', '[A-Za-z0-9._-]+')->name('storage.products');

Route::middleware(['auth'])->group(function () {
    // Modul 4: Kasir POS
    Route::get('/pos', [PosController::class, 'index'])->name('pos.index');
    Route::post('/pos/orders', [PosController::class, 'store'])->name('pos.orders.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Modul 2: Menu & Kategori
    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('products', ProductController::class)->except(['show']);
    Route::patch('/products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability'])
        ->name('products.toggle-availability');

    // Modul 3: Inventory & Belanja
    Route::resource('ingredients', IngredientController::class)->except(['show']);
    Route::get('/stock-ins', [StockInController::class, 'index'])->name('stock-ins.index');
    Route::post('/stock-ins', [StockInController::class, 'store'])->name('stock-ins.store');
    Route::get('/stock-adjustments', [StockAdjustmentController::class, 'index'])->name('stock-adjustments.index');
    Route::post('/stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');
});

require __DIR__.'/auth.php';
