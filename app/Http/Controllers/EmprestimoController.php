<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Emprestimo;
use App\Models\ItemEmprestimo;
use App\Models\Material;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Database\DatabaseManager;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmprestimoController extends Controller
{
    // VERIFICA SE É ADMINISTRADOR
    private function isAdmin(Request $request): bool
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return false;
        }

        return Admin::where('usuario_id', $usuario->id)->exists();
    }

    // INDEX
    public function index(Request $request): View
    {
        $usuario = $request->attributes->get('usuario');
        $emprestimos = Emprestimo::query()
            ->with(['usuario', 'itens.material']);

        if (! $this->isAdmin($request)) {
            $emprestimos->where('id_usuario', $usuario->id);
        }

        return view('emprestimos', [
            'usuario' => $usuario,
            'isAdmin' => $this->isAdmin($request),
            'emprestimos' => $emprestimos->latest('data_emprestimo')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('emprestimos_novo', [
            'usuario' => $request->attributes->get('usuario'),
            'usuarios' => Usuario::query()->where('ativo', true)->orderBy('nome')->get(),
            'materiais' => Material::query()->where('quantidade_disponivel', '>', 0)->orderBy('nome')->get(),
        ]);
    }

    public function storeWeb(Request $request, DatabaseManager $database): RedirectResponse
    {
        $dados = $request->validate([
            'id_usuario' => ['required', 'integer', 'exists:usuarios,id'],
            'id_material' => ['required', 'integer', 'exists:materiais,id'],
            'quantidade' => ['required', 'integer', 'min:1'],
            'data_emprestimo' => ['required', 'date'],
            'data_devolucao' => ['nullable', 'date', 'after_or_equal:data_emprestimo'],
            'status' => ['required', 'in:Ativo,Pendente,Devolvido'],
            'observacao' => ['nullable', 'string'],
        ]);

        $this->registrarEmprestimo($dados, $database);

        return redirect()->route('emprestimos')->with('success', 'Empréstimo cadastrado com sucesso.');
    }

    // LISTAR EMPRÉSTIMOS
    public function listar_emprestimos(Request $request): JsonResponse
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return response()->json([
                'mensagem' => 'Usuário não autenticado.',
            ], 401);
        }

        $emprestimos = Emprestimo::query();

        // Usuário comum visualiza somente seus empréstimos
        if (! $this->isAdmin($request)) {
            $emprestimos->where('id_usuario', $usuario->id);
        }

        return response()->json($emprestimos->get());
    }

    // VER UM EMPRÉSTIMO
    public function ver_emprestimo(Request $request, int $id): JsonResponse
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return response()->json([
                'mensagem' => 'Usuário não autenticado.',
            ], 401);
        }

        $emprestimos = Emprestimo::query();

        if (! $this->isAdmin($request)) {
            $emprestimos->where('id_usuario', $usuario->id);
        }

        $emprestimo = $emprestimos->find($id);

        if (! $emprestimo) {
            return response()->json([
                'mensagem' => 'Empréstimo não encontrado.',
            ], 404);
        }

        return response()->json($emprestimo);
    }

    // CADASTRAR EMPRÉSTIMO - SOMENTE ADMIN
    public function cadastrar_emprestimo(Request $request, DatabaseManager $database): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Acesso negado. Somente administradores podem cadastrar empréstimos.',
            ], 403);
        }

        $dados = $request->validate([
            'id_usuario' => 'required|integer|exists:usuarios,id',
            'id_material' => 'required|integer|exists:materiais,id',
            'quantidade' => 'sometimes|required|integer|min:1',
            'data_emprestimo' => 'required|date',
            'data_devolucao' => 'nullable|date|after_or_equal:data_emprestimo',
            'status' => 'required|string|max:255',
            'observacao' => 'nullable|string',
        ]);

        $dados['quantidade'] ??= 1;

        $emprestimo = $this->registrarEmprestimo($dados, $database);

        return response()->json([
            'mensagem' => 'Empréstimo cadastrado com sucesso!',
            'emprestimo' => $emprestimo,
        ], 201);
    }

    /** @param array<string, mixed> $dados */
    private function registrarEmprestimo(array $dados, DatabaseManager $database): Emprestimo
    {
        return $database->transaction(function () use ($dados): Emprestimo {
            $material = Material::query()->whereKey($dados['id_material'])->lockForUpdate()->firstOrFail();
            $quantidade = (int) $dados['quantidade'];

            if (strtolower($dados['status']) !== 'devolvido' && $material->quantidade_disponivel < $quantidade) {
                throw ValidationException::withMessages([
                    'id_material' => 'A quantidade solicitada excede o estoque disponível.',
                ]);
            }

            $emprestimo = Emprestimo::create([
                'id_usuario' => $dados['id_usuario'],
                'data_emprestimo' => $dados['data_emprestimo'],
                'data_devolucao' => $dados['data_devolucao'] ?? null,
                'status' => $dados['status'],
                'observacao' => $dados['observacao'] ?? null,
            ]);

            ItemEmprestimo::create([
                'id_emprestimo' => $emprestimo->id,
                'id_material' => $material->id,
                'quantidade' => $quantidade,
            ]);

            if (strtolower($dados['status']) !== 'devolvido') {
                $material->decrement('quantidade_disponivel', $quantidade);
            }

            return $emprestimo->load(['usuario', 'itens.material']);
        });
    }

    // ALTERAR EMPRÉSTIMO - SOMENTE ADMIN
    public function alterar_emprestimo(Request $request, $id): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Acesso negado. Somente administradores podem alterar empréstimos.',
            ], 403);
        }

        $emprestimo = Emprestimo::find($id);

        if (! $emprestimo) {
            return response()->json([
                'mensagem' => 'Empréstimo não encontrado.',
            ], 404);
        }

        $dados = $request->validate([
            'id_usuario' => 'sometimes|required|integer|exists:usuarios,id',
            'id_material' => 'sometimes|required|integer|exists:materiais,id',
            'data_emprestimo' => 'sometimes|required|date',
            'data_devolucao' => 'sometimes|nullable|date|after_or_equal:data_emprestimo',
            'status' => 'sometimes|required|string|max:255',
        ]);

        $emprestimo->update($dados);

        return response()->json([
            'mensagem' => 'Empréstimo alterado com sucesso!',
            'emprestimo' => $emprestimo->fresh(),
        ]);
    }

    // DELETAR EMPRÉSTIMO - SOMENTE ADMIN
    public function deletar_emprestimo(Request $request, $id): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Acesso negado. Somente administradores podem excluir empréstimos.',
            ], 403);
        }

        $emprestimo = Emprestimo::find($id);

        if (! $emprestimo) {
            return response()->json([
                'mensagem' => 'Empréstimo não encontrado.',
            ], 404);
        }

        try {
            $emprestimo->delete();

            return response()->json([
                'mensagem' => 'Empréstimo excluído com sucesso!',
            ]);

        } catch (QueryException $e) {

            return response()->json([
                'mensagem' => 'Não foi possível excluir. Existem registros vinculados a este empréstimo.',
            ], 409);
        }
    }
}
