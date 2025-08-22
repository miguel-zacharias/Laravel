<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicoController;

// =============================================
// ROTAS DE CRUD PADRÃO (RESOURCE)
// =============================================
Route::resource('medicos', MedicoController::class);

Route::get('/medicos/export/pdf', [MedicoController::class, 'exportPdf'])->name('medicos.export.pdf');
Route::get('/exportar-medicos', [MedicoController::class, 'exportCsv'])->name('medicos.export.csv');
Route::get('/medicos/json', [MedicoController::class, 'exportJson'])->name('medicos.export.json');
Route::post('/medicos/send-api', [MedicoController::class, 'sendToApi'])->name('medicos.send.api');


