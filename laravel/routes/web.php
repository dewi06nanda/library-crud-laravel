<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\PrestamoController;
Route::get('/', function () {
    return view('principal');
})->name("principal");
Route::get('categorias', [CategoriaController::class,'index'])->name('categorias');
Route::post('/registrar-categoria', [CategoriaController::class,'create'])->name('categorias.crear');
Route::post('/actualizar-categoria', [CategoriaController::class,'update'])->name('categorias.actualizar');
Route::get('/eliminar-categoria-{id}', [CategoriaController::class,'destroy'])->name('categorias.eliminar');

Route::get('libros', [LibroController::class,'index'])->name('libros');
Route::post('/registrar-libro', [LibroController::class,'create'])->name('libros.crear');
Route::post('/actualizar-libro', [LibroController::class,'update'])->name('libros.actualizar');
Route::get('/eliminar-libro-{id}', [LibroController::class,'destroy'])->name('libros.eliminar');

Route::get('estudiantes', [EstudianteController::class,'index'])->name('estudiantes');
Route::post('/registrar-estudiante', [EstudianteController::class,'create'])->name('estudiantes.crear');
Route::post('/actualizar-estudiante', [EstudianteController::class,'update'])->name('estudiantes.actualizar');
Route::get('/eliminar-estudiante-{id}', [EstudianteController::class,'destroy'])->name('estudiantes.eliminar');

Route::get('prestamos', [PrestamoController::class,'index'])->name('prestamos');
Route::post('/registrar-prestamo', [PrestamoController::class,'create'])->name('prestamos.crear');
Route::post('/actualizar-prestamo', [PrestamoController::class,'update'])->name('prestamos.actualizar');
Route::get('/eliminar-prestamo-{id}', [PrestamoController::class,'destroy'])->name('prestamos.eliminar');