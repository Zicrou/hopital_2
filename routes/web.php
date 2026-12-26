<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TypeEtablissementController;

Route::get('/', function () {
    return view('base');
})->name('accueil');

Route::resource('type-etablissements', TypeEtablissementController::class);
