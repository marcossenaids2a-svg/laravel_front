<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class FuncionarioController extends Controller
{
    // Exibir formulário
    public function index(): View
    {
        return view('cadastro_funcionario');
    }

    // Cadastrar funcionário
    public function cadastrar(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:funcionarios,email'],
            'cargo' => ['required', 'string', 'max:100'],
            'senha' => ['required', 'string', 'min:6'],
            'confirmar_senha' => ['required', 'same:senha'],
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
        ]);

        Funcionario::create([
            'nome' => $dados['nome'],
            'email' => $dados['email'],
            'cargo' => $dados['cargo'],
            'senha' => Hash::make($dados['senha']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Funcionário cadastrado com sucesso!'
        ]);
    }
}
