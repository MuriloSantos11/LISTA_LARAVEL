
<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;

class AtivoController extends Controller
{
    /**
     * Retorna o painel geral de ativos.
     */
    public function index(): View
    {
        $metricas = [
            "totalAtivos" => 42,
            "emOperacao" => 37,
            "emManutencao" => 4,
            "parados" => 1,
            "taxaEficiencia" => 88.5
        ];

        return view("ativos.index", [
            "metricas" => $metricas,
            "titulo" => "Painel Geral de Ativos Industriais"
        ]);
    }

    /**
     * Retorna as métricas dos setores fabris.
     */
    public function setores(): JsonResponse
    {
        $setores = [
            ["setor" => "Usinagem", "maquinas" => 15, "eficiencia_media" => 92.5],
            ["setor" => "Estamparia", "maquinas" => 12, "eficiencia_media" => 87.0],
            ["setor" => "Montagem Robótica", "maquinas" => 10, "eficiencia_media" => 95.0]
        ];

        return response()->json([
            "total_setores" => count($setores),
            "setores" => $setores
        ]);
    }

    /**
     * Retorna o status da aplicação.
     */
    public function status(): JsonResponse
    {
        return response()->json([
            "plataforma" => config("app.name"),
            "ambiente" => config("app.env"),
            "version_php" => PHP_VERSION,
            "status" => "ONLINE",
            "timestamp" => now()->toIso8601String()
        ]);
    }

    /**
     * Busca um ativo pelo código.
     */
    public function detalhar(string $codigo): JsonResponse
    {
        if (!preg_match('/^PAT-\d{3}$/', $codigo)) {
            return response()->json(["erro" => "Formato de código inválido."], 400);
        }

        $ativos = [
            "PAT-001" => ["tensao" => "220V", "horas_uso" => 1500],
            "PAT-002" => ["tensao" => "380V", "horas_uso" => 2300]
        ];

        if (!isset($ativos[$codigo])) {
            return response()->json(["erro" => "Ativo não encontrado."], 404);
        }

        return response()->json([
            "codigo" => $codigo,
            "detalhes" => $ativos[$codigo]
        ]);
    }

    /**
     * Verifica a saúde da aplicação.
     */
    public function healthz(): JsonResponse
    {
        return response()->json([
            "status" => "UP",
            "uptime_segundos" => round(microtime(true) - LARAVEL_START, 2),
            "memoria_mb" => round(memory_get_usage(true) / 1024 / 1024, 2)
        ], 200);
    }
}
