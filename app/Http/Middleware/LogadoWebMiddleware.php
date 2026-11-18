<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use App\Models\UsuarioToken;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LogadoWebMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario_id = $request->cookie('usuario_id');
        $token = $request->cookie('token');

        if (! $usuario_id || ! $token) {
            return $this->redirectToLogin();
        }

        $token_usuario = UsuarioToken::where('usuario_id', $usuario_id)
            ->where('token', $token)
            ->where('valido_ate', '>', now())
            ->first();

        if (! $token_usuario) {
            return $this->redirectToLogin();
        }

        $usuario = Usuario::find($usuario_id);

        if (! $usuario || ! $usuario->ativo) {
            return $this->redirectToLogin();
        }

        // Disponibilizar usuário para os controllers
        $request->attributes->set('usuario', $usuario);

        return $next($request);
    }

    private function redirectToLogin(): RedirectResponse
    {
        return redirect()->route('login')->with('error', 'Você precisa estar logado para acessar esta página.')
            ->withCookie(cookie()->forget('usuario_id'))
            ->withCookie(cookie()->forget('token'));
    }
}
