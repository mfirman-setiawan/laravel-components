<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/hapus-agen', [PageController::class, 'hapusAgen'])->name('hapus-agen');
Route::get('/onboarding', [PageController::class, 'onboarding'])->name('onboarding');
