<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// Rota para exibir o formulário de IMC
Route::get('/imc', 'App\Http\Controllers\ImcController@showForm');

// Rota para processar o cálculo do IMC
Route::post('/imc', 'App\Http\Controllers\ImcController@calculateImc');
