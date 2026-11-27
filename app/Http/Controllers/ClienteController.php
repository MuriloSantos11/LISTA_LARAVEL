<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index(): View
    {
        return view("clientes.index", [
            "clientes" => Cliente::all(),
            "titulo" => "Parceiros e Clientes Industriais"
        ]);
    }

    public function create(): View
    {
        return view("clientes.create", [
            "titulo" => "Novo Cadastro de Parceiro Industrial"
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            "razao_social" => "required|min:3",
            "cnpj" => "required|unique:clientes,cnpj",
            "setor" => "required"
        ]);

        Cliente::create($dados + ["status" => "ATIVO"]);

        return redirect()->route("clientes.index")
            ->with("sucesso", "Cliente cadastrado com sucesso");
    }

    public function show(int $cliente): View
    {
        $dados = Cliente::findOrFail($cliente);

        return view("clientes.show", [
            "cliente" => $dados,
            "titulo" => "Ficha Técnica: {$dados->razao_social}"
        ]);
    }

    public function edit(int $cliente): View
    {
        $dados = Cliente::findOrFail($cliente);

        return view("clientes.edit", [
            "cliente" => $dados,
            "titulo" => "Editar Parceiro: {$dados->razao_social}"
        ]);
    }

    public function update(Request $request, int $cliente): RedirectResponse
    {
        $dados = $request->validate([
            "razao_social" => "required|min:3",
            "setor" => "required"
        ]);

        Cliente::findOrFail($cliente)->update($dados);

        return redirect()->route("clientes.show", $cliente)
            ->with("sucesso", "Dados atualizados com sucesso!");
    }

    public function destroy(int $cliente): RedirectResponse
    {
        Cliente::findOrFail($cliente)->delete();

        return redirect()->route("clientes.index")
            ->with("sucesso", "Parceiro removido do sistema");
    }

    public function filtrarPorSetor(?string $setor = null): View
    {
        $consulta = Cliente::query();

        if ($setor !== null) {
            $consulta->where("setor", "like", $setor);
        }

        return view("clientes.index", [
            "clientes" => $consulta->get(),
            "titulo" => $setor ? "Setor: " . ucfirst($setor) : "Todos os Setores"
        ]);
    }

    public function contratosPorAno(int $cliente, int $ano): JsonResponse
    {
        $contratos = [
            ["codigo" => "CT-001", "cliente" => 1, "ano" => 2025],
            ["codigo" => "CT-002", "cliente" => 1, "ano" => 2026],
            ["codigo" => "CT-003", "cliente" => 2, "ano" => 2026]
        ];

        $resultado = array_filter($contratos, function ($contrato) use ($cliente, $ano) {
            return $contrato["cliente"] === $cliente
                && $contrato["ano"] === $ano;
        });

        return response()->json(array_values($resultado));
    }

    public function origemRequisicao(Request $request): JsonResponse
    {
        return response()->json([
            "ip" => $request->ip(),
            "user_agent" => $request->userAgent()
        ]);
    }

    public function auditoriaClientes(): JsonResponse
    {
        $total = Cliente::where("status", "ATIVO")->count();

        return response()->json([
            "total_clientes_ativos" => $total
        ]);
    }

    public function alterarStatus(Request $request, int $id): RedirectResponse
    {
        $cliente = Cliente::findOrFail($id);

        $cliente->status = $cliente->status === "ATIVO"
            ? "SUSPENSO"
            : "ATIVO";

        $cliente->save();

        return redirect()->route("clientes.index")
            ->with("sucesso", "Status atualizado com sucesso!");
    }
}
