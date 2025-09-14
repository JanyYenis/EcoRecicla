<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes();


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['web', 'auth', 'role:super_admin'])->group(function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/clientes', function () {
        return view('clientes.index');
    })->name('clientes.index');

    Route::get('/recolectores', function () {
        return view('recolectores.index');
    })->name('recolectores.index');

    Route::get('/vehiculos', function () {
        return view('vehiculos.index');
    })->name('vehiculos.index');

    Route::get('/rutas', function () {
        return view('rutas.index');
    })->name('rutas.index');

    Route::get('/materiales', function () {
        return view('materiales.index');
    })->name('materiales.index');

    Route::get('/precios', function () {
        return view('precios.index');
    })->name('precios.index');

    Route::get('/recolecciones', function () {
        return view('recolecciones.index');
    })->name('recolecciones.index');

    Route::get('/perfil', function () {
        return view('perfil.index');
    })->name('perfil.index');

    Route::get('/reportes', function () {
        return view('reportes.index');
    })->name('reportes.index');
});

// Recicladores
Route::middleware(['web', 'auth', 'role:recolector'])->group(function () {
    Route::get('/recolector', function () {
        return view('perfil-recolector.index');
    })->name('recolector.index');
    Route::get('/recolector/perfil', function () {
        return view('perfil-recolector.perfil');
    })->name('recolector.perfil');
    Route::get('/recolector/reporte', function () {
        return view('perfil-recolector.reporte');
    })->name('recolector.reporte');
});

// Clientes
Route::middleware(['web', 'auth', 'role:cliente'])->group(function () {
    Route::get('/cliente', function () {
        return view('perfil-cliente.index');
    })->name('cliente.index');
});
