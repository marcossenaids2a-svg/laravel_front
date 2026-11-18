<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\UsuarioToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required', 'string'],
        ]);

        $usuario = Usuario::where('email', $credentials['email'])->first();

        if (! $usuario || ! $usuario->ativo || ! Hash::check($credentials['senha'], $usuario->senha)) {
            return back()
                ->withErrors(['email' => 'E-mail ou senha incorretos.'])
                ->onlyInput('email');
        }

        $token = UsuarioToken::create([
            'usuario_id' => $usuario->id,
            'token' => bin2hex(random_bytes(32)),
            'valido_ate' => now()->addDays(7),
        ]);

        return redirect()->route('dashboard')
            ->withCookie(cookie('usuario_id', (string) $usuario->id, 10080, '/', null, $request->isSecure(), true, false, 'lax'))
            ->withCookie(cookie('token', $token->token, 10080, '/', null, $request->isSecure(), true, false, 'lax'));
    }
}
