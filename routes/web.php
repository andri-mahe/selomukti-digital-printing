<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return '<html><body style="font-family:sans-serif; text-align:center; padding-top:50px;">' .
           '<h1>Selomukti Digital Printing</h1>' .
           '<p>Sistem Pengelolaan Pesanan & Pemantauan Produksi</p>' .
           '<hr style="max-width:400px;margin:20px auto;">' .
           '<p style="color:green; font-weight:bold;">Aplikasi Berjalan Normal di Vercel Serverless!</p>' .
           '</body></html>';
});
