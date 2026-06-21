<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

Route::get('/', [HomeController::class, 'index']);
Route::get('/product/{id}', [HomeController::class, 'show']);

Route::prefix('admin')->group(function () {
    Route::get('/', [AdminController::class, 'index']);
    Route::post('/products', [AdminController::class, 'store']);
    Route::delete('/products/{id}', [AdminController::class, 'destroy']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
});

Route::get('/admin/clear-cache', function () {
    try {
        Http::timeout(5)->post(config('app.cache_manager_url') . '/api/clear-all');
    } catch (\Exception $e) {
        Log::error('Cache manager unreachable: ' . $e->getMessage());
    }
    return redirect('/admin')->with('success', '🗑️ Cache cleared via cache manager!');
});

Route::get('/admin/refresh-cache', function () {
    try {
        Http::timeout(5)->post(config('app.cache_manager_url') . '/api/refresh-all');
    } catch (\Exception $e) {
        Log::error('Cache manager unreachable: ' . $e->getMessage());
    }
    return redirect('/admin')->with('success', '🔄 Cache refreshed via cache manager!');
});