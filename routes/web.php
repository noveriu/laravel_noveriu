<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\RumahsakitController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isNotLoggedIn;
use App\Http\Middleware\isLoggedIn;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [UserController::class, 'indexAdmin']);

Route::get('/register', [UserController::class, 'register'])->middleware(isNotLoggedIn::class);
Route::post('/register', [UserController::class,'store']);

Route::get('/login', [UserController::class, 'login']);
Route::post('/authenticate', [UserController::class, 'authenticate'])->middleware(isNotLoggedIn::class);
Route::post('/logout', [UserController::class, 'logout'])->middleware(isLoggedIn::class);




Route::get('/dashboard/rumahsakit', [RumahsakitController::class, 'indexadmin']);
Route::get('/dashboard/rumahsakit/create', [RumahsakitController::class, 'create']);
Route::post('/dashboard/rumahsakit/store', [RumahsakitController::class, 'store']);
Route::get('/dashboard/rumahsakit/{id}/edit', [RumahsakitController::class, 'edit']);
Route::put('/dashboard/rumahsakit/{id}', [RumahsakitController::class, 'update']);
Route::delete('/dashboard/rumahsakit/{id}', [RumahsakitController::class,'destroy']);


Route::get('/pasien', [PasienController::class, 'index']);
Route::get('/pasien/filter', [PasienController::class, 'filter']);
Route::get('/dashboard/pasien', [PasienController::class, 'indexadmin']);
Route::get('/dashboard/pasien/create', [PasienController::class, 'create']);
Route::post('/dashboard/pasien/store', [PasienController::class, 'store']);
Route::get('/dashboard/pasien/{id}/edit', [PasienController::class, 'edit']);
Route::put('/dashboard/pasien/{id}', [PasienController::class, 'update']);
Route::delete('/dashboard/pasien/{id}', [PasienController::class,'destroy']);



