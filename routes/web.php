<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AcceuilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\InformationController;


Route::get('/', [AcceuilController::class , 'index'])->name('homepage');

Route::get('/profiles', [ProfileController::class , 'index'])->name('profiles.index');

Route::get('/profiles/create', [ProfileController::class , 'create'])->name('create');

Route::post('/profiles/store', [ProfileController::class , 'store'])->name('store');

Route::delete('/profiles/{profile}', [ProfileController::class , 'destroy'])->name('profiles.destroy');

Route::get('/profiles/{profile}/edite', [ProfileController::class , 'edite'])->name('profiles.edite');

Route::put('/profiles/{profile}', [ProfileController::class , 'update'])->name('profiles.update');

Route::get('/profile/{id}', [ProfileController::class , 'show'])->name('profiles.show')->where('id' , '\d+');

Route::get('/information', [InformationController::class , 'index'])->name('info.index');


