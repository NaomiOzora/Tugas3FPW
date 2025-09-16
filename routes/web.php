<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\MakananController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('app');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/lokasi', function () {
    return view('lokasi');
});

Route::get('/buku', [BukuController::class,'index']);
Route::get('/tambah-buku', [BukuController::class,'create']);
Route::post('/simpan-buku', [BukuController::class,'store']);

Route::get('/makanan', [MakananController::class,'index']);
Route::get('/tambah-makanan', [MakananController::class,'create']);
Route::post('/simpan-makanan', [MakananController::class,'store']);