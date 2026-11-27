<?php
declare(strict_types=1);

use App\Http\Controllers\AtivoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\FornecedorController;
use Illuminate\Support\Facades\Route;

Route::get("/", [AtivoController::class, "index"])
    ->name("ativos.index");

Route::get("/status", [AtivoController::class, "status"])
    ->name("ativos.status");

Route::get("/clientes/setor/{setor?}", [ClienteController::class, "filtrarPorSetor"])
    ->whereAlphaNumeric("setor")
    ->name("clientes.setor");

Route::get("/clientes/origem", [ClienteController::class, "origemRequisicao"])
    ->name("clientes.origem");

Route::get("/clientes/{cliente}/contratos/{ano}", [ClienteController::class, "contratosPorAno"])
    ->whereNumber("cliente")
    ->where("ano", "[0-9]{4}")
    ->name("clientes.contratos");

Route::prefix("admin")->name("admin.")->group(function () {
    Route::get("/auditoria/clientes", [ClienteController::class, "auditoriaClientes"])
        ->name("auditoria.clientes");
});

// Exercício 5
Route::patch("/clientes/{id}/status", [ClienteController::class, "alterarStatus"])
    ->whereNumber("id")
    ->name("clientes.status");

Route::resource("clientes", ClienteController::class)
    ->whereNumber("cliente");

Route::resource("fornecedores", FornecedorController::class)
    ->only(["index", "show"]);

Route::get("/setores", [AtivoController::class, "setores"])
    ->name("ativos.setores");

Route::get("/ativos/{codigo}", [AtivoController::class, "detalhar"])
    ->name("ativos.detalhar");

Route::get("/healthz", [AtivoController::class, "healthz"])
    ->name("ativos.healthz");
