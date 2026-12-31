<?php

use App\Http\Controllers\ConsultationPreNataleController;
use App\Http\Controllers\OuiNonController;
use App\Http\Controllers\TypeEtablissementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('base');
})->name('accueil');

// Routes for Type Etablissements
Route::resource('type-etablissements', TypeEtablissementController::class);
// Routes for Consultation Pre-Natale
Route::get('cpn', [ConsultationPreNataleController::class, 'index'])->name('cpn.index');
Route::get('cpn/create', [ConsultationPreNataleController::class, 'create'])->name('cpn.create');
Route::post('cpn', [ConsultationPreNataleController::class, 'store'])->name('cpn.store');
Route::get('cpn/{id}', [ConsultationPreNataleController::class, 'show'])->name('cpn.show');
Route::get('cpn/{id}/edit', [ConsultationPreNataleController::class, 'edit'])->name('cpn.edit');
Route::put('cpn/{id}', [ConsultationPreNataleController::class, 'update'])->name('cpn.update');

// Routes for Oui/Non
Route::get('oui-non', [OuiNonController::class, 'index'])->name('oui-non.index');
Route::get('oui-non/create', [OuiNonController::class, 'create'])->name('oui-non.create');
Route::post('oui-non', [OuiNonController::class, 'store'])->name('oui-non.store');
Route::get('oui-non/{id}', [OuiNonController::class, 'show'])->name('oui-non.show');
Route::get('oui-non/{id}/edit', [OuiNonController::class, 'edit'])->name('oui-non.edit');
Route::put('oui-non/{id}', [OuiNonController::class, 'update'])->name('oui-non.update');
