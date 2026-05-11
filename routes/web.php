<?php

use App\Http\Controllers\PetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/pets');

Route::get('/pets', [PetController::class, 'index'])->name('pets.index');
Route::get('/pets/create', [PetController::class, 'create'])->name('pets.create');
Route::post('/pets', [PetController::class, 'store'])->name('pets.store');
Route::get('/pets/{pet}', [PetController::class, 'show'])
    ->whereNumber('pet')
    ->name('pets.show');
Route::get('/pets/{pet}/edit', [PetController::class, 'edit'])
    ->whereNumber('pet')
    ->name('pets.edit');
Route::put('/pets/{pet}', [PetController::class, 'update'])
    ->whereNumber('pet')
    ->name('pets.update');
Route::delete('/pets/{pet}', [PetController::class, 'destroy'])
    ->whereNumber('pet')
    ->name('pets.destroy');
