<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use App\Models\UsuarioToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginApiMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuarioId = $request->cookie('usuario_id') ?? $request->input('usuario_id');
        $tokenValue = $request->cookie('token') ?? $request->input('token');

        if (! $usuarioId || ! $tokenValue) {
            return $this->unauthenticatedResponse();
        }

        $token = UsuarioToken::where('usuario_id', $usuarioId)
            ->where('token', $tokenValue)
            ->where('valido_ate', '>', now())
            ->first();

        $usuario = Usuario::whereKey($usuarioId)
            ->where('ativo', true)
            ->first();

        if (! $token || ! $usuario) {
            return $this->unauthenticatedResponse();
        }

        $request->attributes->set('usuario', $usuario);

        return $next($request);
    }

    private function unauthenticatedResponse(): JsonResponse
    {
        return response()->json([
            'message' => 'Token inválido ou expirado.',
            'erro' => 's',
        ], 401);
    }
}
