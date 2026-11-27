
<?php

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;

// Rota principal: Dashboard de Ativos Fabris
Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

// Rota de status da aplicação
Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

// Rota de busca de clientes por setor
Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->name("clientes.setor")
    ->whereAlphaNumeric("setor");

// Rotas RESTful de clientes
Route::resource("clientes", ClienteController::class)
    ->whereNumber("clientes");

// Exercício 1: Telemetria dos setores fabris
Route::get("/setores", [AtivoController::class, "setores"])
    ->name("ativos.setores");
