<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DadosClienteController;
use App\Http\Controllers\CepController;

Route::get('/', [DadosClienteController::class, 'index'])->name('clientes.index');
Route::delete('/clientes/{id}', [DadosClienteController::class, 'destroy'])->name('clientes.destroy');

Route::get('/cliente/{id}/edit', [DadosClienteController::class, 'edit'])->name('clientes.edit');
Route::put('/cliente/{id}', [DadosClienteController::class, 'update'])->name('clientes.update');

Route::get('/cliente/create', [DadosClienteController::class, 'create'])->name('cliente.create');
Route::post('/clientes', [DadosClienteController::class, 'store'])->name('clientes.store');

Route::get('/buscar-cep/{cep}', [CepController::class, 'buscar']);