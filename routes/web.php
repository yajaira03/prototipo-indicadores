<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['middleware' => 'auth'], function() {
   Route::resource('users', UserController::class);
   Route::resource('permissions', App\Http\Controllers\PermissionController::class);
   Route::resource('roles', App\Http\Controllers\RoleController::class);
   Route::resource('modulo', App\Http\Controllers\ModulosController::class);
   Route::resource('unidades', App\Http\Controllers\UnidadController::class);
   Route::resource('indicadores', App\Http\Controllers\IndicadorController::class);
   Route::resource('indicadores_items', App\Http\Controllers\IndicadoresItemController::class);
});