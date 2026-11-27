<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class FornecedorController extends Controller
{
    /**
     * Listar fornecedores cadastrados.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            ["id" => 1, "nome" => "Fornecedor Industrial A"],
            ["id" => 2, "nome" => "Fornecedor Industrial B"],
            ["id" => 3, "nome" => "Fornecedor Industrial C"]
        ]);
    }

    /**
     * Exibir um fornecedor específico.
     */
    public function show(int $id): JsonResponse
    {
        return response()->json([
            "id" => $id,
            "nome" => "Fornecedor Industrial " . $id
        ]);
    }
}
