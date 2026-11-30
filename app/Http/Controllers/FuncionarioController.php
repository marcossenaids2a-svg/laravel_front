<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;

class FuncionarioController extends Controller
{
    // Exibir formulário de cadastro
    public function index(): View
    {
        return view('cadastro_funcionario');
    }

    public function editar(Funcionario $funcionario): View
    {
        return view('editar_funcionario', [
            'funcionario' => $funcionario,
        ]);
    }

    // Buscar informações de um funcionário
    public function show(Funcionario $funcionario): JsonResponse
    {
        return response()->json(
            $this->dadosResposta($funcionario)
        );
    }

    // Cadastrar funcionário
    public function cadastrar(Request $request): JsonResponse|RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:funcionarios,email'],
            'cargo' => ['required', 'string', 'max:100'],
            'senha' => ['required', 'string', 'min:6'],
            'confirmar_senha' => ['required', 'same:senha'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:204800'],
        ], [
            'imagem.image' => 'Selecione um arquivo de imagem válido.',
        ]);

        $funcionario = new Funcionario();

        $funcionario->nome = $dados['nome'];
        $funcionario->email = $dados['email'];
        $funcionario->cargo = $dados['cargo'];
        $funcionario->senha = Hash::make($dados['senha']);

        if ($request->hasFile('imagem')) {
            $funcionario->imagem = $this->armazenarImagem($request);
        }

        $funcionario->save();

        if (!$request->expectsJson()) {
            return redirect()->route('funcionario.index')
                ->with('success', 'Funcionário cadastrado com sucesso!');
        }

        return response()->json([
            'success' => true,
            'message' => 'Funcionário cadastrado com sucesso!',
            'funcionario' => $this->dadosResposta($funcionario),
        ]);
    }

    // Atualizar funcionário
    public function atualizar(Request $request, Funcionario $funcionario): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('funcionarios', 'email')->ignore($funcionario),
            ],
            'cargo' => ['required', 'string', 'max:100'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:204800'],
        ], [
            'imagem.image' => 'Selecione um arquivo de imagem válido.',
        ]);

        $imagemAntiga = $funcionario->imagem;
        $imagemNova = null;

        if ($request->hasFile('imagem')) {
            $imagemNova = $this->armazenarImagem($request);
            $dados['imagem'] = $imagemNova;
        }

        $funcionario->update($dados);

        if ($imagemNova && $imagemAntiga && $imagemNova !== $imagemAntiga) {
            $discoPublico = Storage::disk('public');

            if ($discoPublico->exists($imagemAntiga) && ! $discoPublico->delete($imagemAntiga)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Os dados foram atualizados, mas não foi possível excluir a imagem anterior.',
                ], 500);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Funcionário atualizado com sucesso!',
            'funcionario' => $this->dadosResposta($funcionario->fresh()),
        ]);
    }

    // Excluir funcionário
    public function deletar_funcionario(Request $request): JsonResponse
    {
        $dados = $request->validate([
            'id_funcionario' => ['required', 'integer'],
        ]);

        $funcionario = Funcionario::find($dados['id_funcionario']);

        if (!$funcionario) {
            return response()->json([
                'success' => false,
                'erro' => 's',
                'mensagem' => 'Funcionário não encontrado!',
            ], 404);
        }

        if ($funcionario->imagem) {
            $discoPublico = Storage::disk('public');

            if ($discoPublico->exists($funcionario->imagem) && ! $discoPublico->delete($funcionario->imagem)) {
                return response()->json([
                    'success' => false,
                    'erro' => 's',
                    'mensagem' => 'Não foi possível excluir a imagem do funcionário.',
                ], 500);
            }
        }

        if (!$funcionario->delete()) {
            return response()->json([
                'success' => false,
                'erro' => 's',
                'mensagem' => 'Não foi possível excluir o funcionário.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'erro' => 'n',
            'mensagem' => 'Funcionário excluído com sucesso!',
        ]);
    }

    // Preparar informações para retornar ao AJAX
    private function dadosResposta(Funcionario $funcionario): array
    {
        return [
            'id' => $funcionario->id,
            'nome' => $funcionario->nome,
            'email' => $funcionario->email,
            'cargo' => $funcionario->cargo,
            'imagem' => $funcionario->imagem,
            'imagem_url' => $funcionario->imagem
                ? Storage::disk('public')->url($funcionario->imagem)
                : null,
        ];
    }

    // Armazenar imagem
    private function armazenarImagem(Request $request): string
    {
        $caminho = $request->file('imagem')->store('funcionarios', 'public');

        if ($caminho === false) {
            throw new RuntimeException(
                'Não foi possível armazenar a imagem do funcionário.'
            );
        }

        return $caminho;
    }
}
