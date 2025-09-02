<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// Auth
// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Registro
Route::get('/registro', [AuthController::class, 'showRegister'])->name('registro.form');
Route::post('/registro', [AuthController::class, 'register'])->name('registro');

// Logout
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Usuarios
Route::post('/registro', [UserController::class, 'store'])->name('registro');

// Carrito
Route::get('/carrito', [CartController::class, 'index'])->name('carrito');
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('carrito.add');

// Ordenes / Pagos
Route::post('/procesar-compra', [OrderController::class, 'procesarCompra'])->name('procesar.compra');
Route::post('/procesar-pago', [OrderController::class, 'procesarPago'])->name('procesar.pago');

// Admin
Route::get('/admin/productos', [AdminController::class, 'productos'])->name('admin.productos');
Route::post('/admin/crear', [AdminController::class, 'crear'])->name('admin.crear');


Route::get('/', function () {
    return view('index');
});
