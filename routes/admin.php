<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\HomeController;
use App\Http\Controllers\Admin\ModulosController;
use App\Http\Controllers\Admin\PermisosController;
use App\Http\Controllers\Admin\UsuarioController;

Route::get('',[HomeController::class, 'index'])->name('admin.home');
Route::resource('modulo',ModulosController::class)->names('admin.modulo');
Route::resource('permiso',PermisosController::class)->names('admin.permiso');
Route::resource('usuarios',UsuarioController::class)->names('admin.usuarios');
