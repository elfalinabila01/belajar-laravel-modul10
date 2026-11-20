<?php

use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController; 

Route::get('/', function () {
    return view('pages.beranda');
});


Route::get('/about', function () {
    return view('pages.about', [
        'nama'=> 'Sendy Prayogo',
        'kelas'=> 'TSM-00',
        'nim' => '0123456789',
    ]);
});

Route::view('/contact', 'pages.contact');
 
Route::get('/sapa', [SapaController::class, 'index']);

Route::get('/product', [ProductController::class, 'index']);

Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

Route::post('/product', [ProductController::class, 'store']);

// Menampilkan detail produk
Route::get('/product/{id}', [ProductController::class, 'show']);

// Menampilkan form edit produk
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// Menyimpan perubahan produk
Route::put('/product/{id}', [ProductController::class, 'update']);

// Menghapus produk
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

Route::resource('/category', CategoryController::class); 