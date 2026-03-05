<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuteurController;
use App\Http\Controllers\LivreController;

Route::get('/', fn() => redirect()->route('livres.index'));

Route::resource('auteurs', AuteurController::class);
Route::resource('livres', LivreController::class);