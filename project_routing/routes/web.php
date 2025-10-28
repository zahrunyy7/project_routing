<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
*/

// 1. Route untuk Tampilan Utama (Homepage)
Route::get('/', function () {
    return view('home');
});

// 2. Route untuk Menampilkan Tiket
// /tiket/{tempat}/{harga}
Route::get('/tiket/{tempat}/{harga}', function ($tempat, $harga) {
    
    // Memproses data: mengganti '-' di URL dengan spasi untuk tampilan
    $nama_tempat_bersih = str_replace('-', ' ', $tempat);

    // Mengembalikan view 'tiket' dengan data yang sudah diproses
    return view('tiket', [
        'nama_tempat' => $nama_tempat_bersih,
        'harga_tiket' => $harga // Harga dikirim apa adanya, akan diformat di view
    ]);
});