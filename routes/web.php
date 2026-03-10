<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\DepanController;
use App\Http\Controllers\UmkmController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

Route::get('/', [DepanController::class, 'index']);

/* UMKM registration and lookup */
Route::get('/register', [UmkmController::class,'create']);
Route::post('/daftar-umkm', [UmkmController::class,'store']);

Route::get('/cek-umkm', [UmkmController::class,'cekForm']);
Route::post('/cek-umkm', [UmkmController::class,'cekUmkm']);

Route::get('/get-kelurahan/{id}', function ($id) {
    $kelurahan = DB::table('kelurahan')
                    ->where('ID_KECAMATAN',$id)
                    ->get();

    return response()->json($kelurahan);
});