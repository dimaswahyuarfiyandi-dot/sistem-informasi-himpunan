<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAnggotaController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\GaleriController;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'loginForm']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/admin', [AuthController::class, 'dashboard']);

/*
|--------------------------------------------------------------------------
| CRUD ANGGOTA
|--------------------------------------------------------------------------
*/
Route::get('/admin/anggota', [AdminAnggotaController::class, 'index']);
Route::get('/admin/anggota/create', [AdminAnggotaController::class, 'create']);
Route::post('/admin/anggota/store', [AdminAnggotaController::class, 'store']);
Route::get('/admin/anggota/edit/{id}', [AdminAnggotaController::class, 'edit']);
Route::post('/admin/anggota/update/{id}', [AdminAnggotaController::class, 'update']);
Route::get('/admin/anggota/delete/{id}', [AdminAnggotaController::class, 'destroy']);
Route::get('/admin/anggota/show/{id}', [AdminAnggotaController::class, 'show']);
Route::get('/admin/profil', [AuthController::class, 'profil']);
Route::get('/admin/galeri', [GaleriController::class, 'tampil']);

/*kelola profil*/
Route::get('/admin/kelola-profil', [ProfilController::class, 'edit']);
Route::post('/admin/kelola-profil/update', [ProfilController::class, 'update']);

/*kelola galeri*/
Route::get('/admin/galeri/kelola-galeri', [GaleriController::class,'index']);
Route::get('/admin/galeri/kelola-galeri/create', [GaleriController::class,'create']);
Route::post('/admin/galeri/kelola-galeri/store', [GaleriController::class,'store']);
Route::get('/admin/galeri/kelola-galeri/edit/{id}', [GaleriController::class, 'edit']);
Route::post('/admin/galeri/kelola-galeri/update/{id}', [GaleriController::class, 'update']);
Route::get('/admin/galeri/kelola-galeri/delete/{id}', [GaleriController::class,'destroy']);


/*
|--------------------------------------------------------------------------
| LOGIN ANGGOTA
|--------------------------------------------------------------------------
*/

Route::get('/login-anggota', [AuthController::class, 'loginAnggotaForm']);
Route::post('/login-anggota', [AuthController::class, 'loginAnggota']);

/*
|--------------------------------------------------------------------------
| DASHBOARD ANGGOTA
|--------------------------------------------------------------------------
*/

Route::get('/anggota', [AuthController::class, 'dashboardAnggota']);

/*PROFIL ANGGOTA*/
Route::get('/anggota/profil', [AuthController::class, 'profilAnggota']);

/*
|--------------------------------------------------------------------------
| DATA ANGGOTA (ANGGOTA)
|--------------------------------------------------------------------------
*/

Route::get('/anggota/data-anggota', [AuthController::class, 'dataAnggota']);
Route::get('/anggota/detail/{id}', [AuthController::class, 'detailAnggota']);

/*
|--------------------------------------------------------------------------
| PROFIL HIMPUNAN (ANGGOTA)
|--------------------------------------------------------------------------
*/

Route::get('/anggota/profil-himpunan', [AuthController::class, 'profilHimpunanAnggota']);
Route::get('/anggota/galeri', [AuthController::class, 'galeriAnggota']);