<?php

use App\Http\Controllers\ClaseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route; // Usamos ClaseController para evitar conflictos

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// Rutas protegidas que requieren que el usuario haya iniciado sesión
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::get('/users/export/pdf', [UserController::class, 'exportUsersPdf'])->name('Users.export.all.pdf');
    Route::get('/users/export/excel', [UserController::class, 'exportUsersExcel'])->name('Users.export.all.excel');
    Route::get('/users/{id}/export/pdf', [UserController::class, 'exportUserPdf'])->whereNumber('id')->name('Users.export.single.pdf');
    Route::get('/users/{id}/export/excel', [UserController::class, 'exportUserExcel'])->whereNumber('id')->name('Users.export.single.excel');

    // Módulo de Usuarios (CRUD completo: index, create, store, show, edit, update, destroy)
    Route::resource('users', UserController::class)->names('Users');
    Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('Users.toggleStatus');

    Route::get('/classes/export/pdf', [ClaseController::class, 'exportClassesPdf'])->name('Classes.export.all.pdf');
    Route::get('/classes/export/excel', [ClaseController::class, 'exportClassesExcel'])->name('Classes.export.all.excel');
    Route::get('/classes/{id}/export/pdf', [ClaseController::class, 'exportClassPdf'])->whereNumber('id')->name('Classes.export.single.pdf');
    Route::get('/classes/{id}/export/excel', [ClaseController::class, 'exportClassExcel'])->whereNumber('id')->name('Classes.export.single.excel');

    // Módulo de Clases (CRUD completo)
    Route::resource('classes', ClaseController::class)->names('Classes');
    Route::patch('/classes/{class}/status', [ClaseController::class, 'toggleStatus'])->name('Classes.toggleStatus');

    // Ruta para guardar las clases seleccionadas de un usuario
    Route::put('/users/{user}/clases', [UserController::class, 'updateClases'])->name('Users.updateClases');

});
