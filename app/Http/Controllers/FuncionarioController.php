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
    public function index(): View
    {
        return view('cadastro_funcionario');
    }

    public function show(Funcionario $funcionario): JsonResponse
    {
        return response()->json($this->dadosResposta($funcionario));
    }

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
            'nome.required' => 'Informe o nome.',
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'cargo.required' => 'Informe o cargo.',
            'senha.required' => 'Informe a senha.',
            'senha.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'confirmar_senha.required' => 'Confirme a senha.',
            'confirmar_senha.same' => 'As senhas não são iguais.',
            'imagem.image' => 'Selecione um arquivo de imagem válido.',
            'imagem.mimes' => 'Utilize uma imagem JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar 200 MB.',
        ]);

        $funcionario = new Funcionario([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'cargo' => $dados['cargo'],
            'senha' => Hash::make($dados['senha']),
        ]);

        if ($request->hasFile('imagem')) {
            $funcionario->imagem = $this->armazenarImagem($request);
        }

        $funcionario->save();

        if (! $request->expectsJson()) {
            return redirect()->route('funcionario.index')
                ->with('success', 'Funcionário cadastrado com sucesso!');
        }

        return response()->json([
            'success' => true,
            'message' => 'Funcionário cadastrado com sucesso!',
            'funcionario' => $this->dadosResposta($funcionario),
        ]);
    }

    public function atualizar(Request $request, Funcionario $funcionario): JsonResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('funcionarios', 'email')->ignore($funcionario)],
            'cargo' => ['required', 'string', 'max:100'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:204800'],
        ], [
            'nome.required' => 'Informe o nome.',
            'email.required' => 'Informe o e-mail.',
            'email.email' => 'Informe um e-mail válido.',
            'email.unique' => 'Este e-mail já está cadastrado.',
            'cargo.required' => 'Informe o cargo.',
            'imagem.image' => 'Selecione um arquivo de imagem válido.',
            'imagem.mimes' => 'Utilize uma imagem JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem não pode ultrapassar 200 MB.',
        ]);

        if ($request->hasFile('imagem')) {
            $dados['imagem'] = $this->armazenarImagem($request);
        }

        $funcionario->update($dados);

        return response()->json([
            'success' => true,
            'message' => 'Funcionário atualizado com sucesso!',
            'funcionario' => $this->dadosResposta($funcionario->fresh()),
        ]);
    }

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

    private function armazenarImagem(Request $request): string
    {
        $caminho = $request->file('imagem')->store('funcionarios', 'public');

        if ($caminho === false) {
            throw new RuntimeException('Não foi possível armazenar a imagem do funcionário.');
        }

        return $caminho;
    }
}
