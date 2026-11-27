<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\UserController;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PagesController;

// Rutas públicas
Route::get('/', [PagesController::class, 'home'])->name('home');
Route::get('peticiones', [PeticioneController::class, 'index'])->name('peticiones.index'); // <-- ¡AQUÍ ESTÁ LA NUEVA RUTA!
Route::get('peticion/{id}', [PeticioneController::class, 'show'])->name('peticiones.show'); // <-- ¡AQUÍ ESTÁ LA NUEVA RUTA!

// Rutas protegidas que requieren autenticación
Route::middleware('auth')->group(function () {
    Route::get('mispeticiones', [PeticioneController::class, 'listMine'])->name('peticiones.mine');
    Route::get('peticion/add', [PeticioneController::class, 'create'])->name('peticiones.create');
    Route::post('peticion', [PeticioneController::class, 'store'])->name('peticiones.store');
    Route::get('peticiones/edit/{id}', [PeticioneController::class, 'edit'])->name('peticiones.edit');
    Route::put('peticiones/{id}', [PeticioneController::class, 'update'])->name('peticiones.update');
    Route::delete('peticiones/{id}', [PeticioneController::class, 'delete'])->name('peticiones.delete');
    Route::post('peticiones/firmar/{id}', [PeticioneController::class, 'firmar'])->name('peticiones.firmar');
    Route::get('peticionesfirmadas', [UserController::class, 'peticionesFirmadas'])->name('peticiones.peticionesfirmadas');
});
