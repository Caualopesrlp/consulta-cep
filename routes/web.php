<?php

use App\Http\Controllers\CepController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CepController::class, 'index']);
Route::get('/consultar-cep', [CepController::class, 'consultar'])->name('consultar.cep');
