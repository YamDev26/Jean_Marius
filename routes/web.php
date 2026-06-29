<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenerateController;

Route::get('/', [GenerateController::class, 'index']);
Route::get('/index', [GenerateController::class, 'index_2']);

Route::get('/pfd', [GenerateController::class, 'generete'])->name('pdf');

// Le principe est simple :
// 👉 20% pour la croissance (investissements + compétences)
// 👉 10% pour la stabilité (fonds d’urgence)
// 👉 60% pour les essentiels
// 👉 10% pour le plaisir