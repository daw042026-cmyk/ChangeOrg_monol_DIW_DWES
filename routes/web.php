<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\PeticioneController;
use App\Http\Controllers\UserController;
use App\Models\Peticione;
use App\Models\Categoria;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PagesController;

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';

Route::get('/', [PagesController::class, 'home'])->name('home');
Route::get('peticiones', [PeticioneController::class, 'index'])->name('peticiones.index'); // <-- ¡AQUÍ ESTÁ LA NUEVA RUTA!
Route::get('peticion/{id}', [PeticioneController::class, 'show'])
    ->whereNumber('id')
    ->name('peticiones.show'); // <-- ¡AQUÍ ESTÁ LA NUEVA RUTA!


// Rutas protegidas que requieren autenticación

Route::controller(\App\Http\Controllers\PeticioneController::class)->group(function () {

    Route::get('mispeticiones', 'listMine')->name('peticiones.mine')->middleware('auth');
    Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas')->middleware('auth')   ;

    Route::get('peticion/add', 'create')->name('peticiones.create');
    Route::post('peticion', 'store')->name('peticiones.store');
    Route::delete('peticiones/{id}', 'destroy')->name('peticiones.delete');
    Route::put('peticiones/{id}', 'update')->name('peticiones.update');
    Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
    Route::get('peticiones/edit/{id}', 'update')->name('peticiones.edit');
    Route::get('peticionesfirmadas', 'peticionesFirmadas')
        ->name('peticiones.peticionesfirmadas')
        ->middleware('auth');
    Route::get('mispeticiones', 'listmine')->name('peticiones.mine')->middleware('auth');
    Route::get('peticionesfirmadas', 'peticionesFirmadas')->name('peticiones.peticionesfirmadas')->middleware('auth');

    Route::get('peticion/add', 'create')->name('peticiones.create');
    Route::post('peticion', 'store')->name('peticiones.store');

    Route::put('peticiones/{id}', 'update')->name('peticiones.update')->middleware('auth');
    Route::delete('peticiones/{id}', 'destroy')->name('peticiones.delete')->middleware('auth');

    Route::post('peticiones/firmar/{id}', 'firmar')->name('peticiones.firmar');
});
