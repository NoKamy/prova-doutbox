<?php

use App\Http\Controllers\CobrancaController;
use Illuminate\Support\Facades\Route;


Route::get("/", function(){ return view('index');});

Route::post('/register', [CobrancaController::class, 'criarCobranca'])->name('CriarCobranca');