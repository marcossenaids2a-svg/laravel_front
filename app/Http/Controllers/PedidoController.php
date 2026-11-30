<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pedido;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    // Verificar se o usuário logado é administrador
    private function isAdmin(Request $request): bool
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return false;
        }

        return Admin::where('usuario_id', $usuario->id)->exists();
    }

    // Abrir página de pedidos
    public function index(Request $request): View
    {
        return view('pedidos', [
            'usuario' => $request->attributes->get('usuario'),
            'isAdmin' => $this->isAdmin($request),
        ]);
    }

    // Listar pedidos
    public function listar_pedidos(Request $request): JsonResponse
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return response()->json([
                'mensagem' => 'Usuário não autenticado.',
            ], 401);
        }

        $pedidos = Pedido::query();

        // Usuário comum visualiza somente seus pedidos
        if (! $this->isAdmin($request)) {
            $pedidos->where('id_usuario', $usuario->id);
        }

        return response()->json($pedidos->get());
    }

    // Consultar pedido por ID
    public function ver_pedido(Request $request, int $id): JsonResponse
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            return response()->json([
                'mensagem' => 'Usuário não autenticado.',
            ], 401);
        }

        $pedidos = Pedido::query();

        if (! $this->isAdmin($request)) {
            $pedidos->where('id_usuario', $usuario->id);
        }

        $pedido = $pedidos->find($id);

        if (! $pedido) {
            return response()->json([
                'mensagem' => 'Pedido não encontrado.',
            ], 404);
        }

        return response()->json($pedido);
    }

    // Cadastrar pedido (somente administrador)
    public function cadastrar_pedido(Request $request): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Você não tem permissão para cadastrar pedidos.',
            ], 403);
        }

        $dados = $request->validate([
            'id_usuario' => 'required|integer|exists:usuarios,id',
            'id_material' => 'required|integer|exists:materiais,id',
            'data_pedido' => 'required|date',
            'status' => 'required|string|max:255',
        ]);

        $pedido = Pedido::create($dados);

        return response()->json([
            'mensagem' => 'Pedido cadastrado com sucesso!',
            'pedido' => $pedido,
        ], 201);
    }

    // Alterar pedido (somente administrador)
    public function alterar_pedido(Request $request, int $id): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Você não tem permissão para alterar pedidos.',
            ], 403);
        }

        $pedido = Pedido::find($id);

        if (! $pedido) {
            return response()->json([
                'mensagem' => 'Pedido não encontrado.',
            ], 404);
        }

        $dados = $request->validate([
            'id_usuario' => 'sometimes|required|integer|exists:usuarios,id',
            'id_material' => 'sometimes|required|integer|exists:materiais,id',
            'data_pedido' => 'sometimes|required|date',
            'status' => 'sometimes|required|string|max:255',
        ]);

        $pedido->update($dados);

        return response()->json([
            'mensagem' => 'Pedido alterado com sucesso!',
            'pedido' => $pedido->fresh(),
        ]);
    }

    // Excluir pedido (somente administrador)
    public function destroy(Request $request, int $id): JsonResponse
    {
        if (! $this->isAdmin($request)) {
            return response()->json([
                'mensagem' => 'Você não tem permissão para excluir pedidos.',
            ], 403);
        }

        $pedido = Pedido::find($id);

        if (! $pedido) {
            return response()->json([
                'mensagem' => 'Pedido não encontrado.',
            ], 404);
        }

        try {
            $pedido->delete();

            return response()->json([
                'mensagem' => 'Pedido excluído com sucesso!',
            ]);

        } catch (QueryException $e) {
            return response()->json([
                'mensagem' => 'Não foi possível excluir o pedido, pois existem registros relacionados.',
            ], 409);
        }
    }
}
