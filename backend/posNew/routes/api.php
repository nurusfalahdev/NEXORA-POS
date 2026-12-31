<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Datanotacontroller;
use App\Http\Controllers\DatatagihanController;
use App\Http\Controllers\Notacontroller;
use App\Http\Controllers\Productscontroller;
use App\Http\Controllers\TagihanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// produk
Route::get('/produk', [Productscontroller::class, 'index']);
Route::post('/produk', [Productscontroller::class, 'store']);
Route::put('/produk/{id}', [Productscontroller::class, 'update']);
Route::delete('/produk/{id}', [ProductsController::class, 'destroy']);

// excel import
Route::post('/produk/import', [Productscontroller::class, 'importExcel']);
// export excel
Route::get('/produk/export', [Productscontroller::class, 'exportExcel']);

// customer
Route::get('/customer', [CustomerController::class, 'index']);
Route::post('/customer', [CustomerController::class, 'store']);
Route::put('/customer/{id}', [CustomerController::class, 'update']);
Route::delete('/customer/{id}', [CustomerController::class, 'destroy']);

// pengiriman
Route::get('/kirim', [Notacontroller::class, 'index']);
Route::post('/kirim', [Notacontroller::class, 'store']);
Route::delete('/kirim/{id}', [Notacontroller::class, 'destroy']);
Route::put('/kirim/{id}', [Notacontroller::class, 'update']);

// data nota
Route::get('/nota-items', [Datanotacontroller::class, 'index']);
Route::get('/nota-items/{id}', [Datanotacontroller::class, 'show']);

// penjualan
Route::get('/penjualan', [TagihanController::class, 'index']);
Route::post('/penjualan', [TagihanController::class, 'store']);
Route::delete('/penjualan/{id}', [TagihanController::class, 'destroy']);
Route::put('/penjualan/{id}', [TagihanController::class, 'update']);

// nota penjualan
Route::get('/penjualan-items', [DatatagihanController::class, 'index']);
Route::get('/penjualan-items/{id}', [DatatagihanController::class, 'show']);

// dashbooard
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::get('/dashboard/chart-data', [DashboardController::class, 'chartData']);


