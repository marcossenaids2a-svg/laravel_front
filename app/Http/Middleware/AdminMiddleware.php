<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use App\Models\Usuario;
use App\Models\UsuarioToken;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->attributes->get('usuario');

        if (! $usuario) {
            $usuarioId = $request->cookie('usuario_id') ?? $request->input('usuario_id');
            $tokenValue = $request->cookie('token') ?? $request->input('token');

            if (! $usuarioId || ! $tokenValue) {
                return $this->unauthenticatedResponse($request);
            }

            $token = UsuarioToken::where('usuario_id', $usuarioId)
                ->where('token', $tokenValue)
                ->where('valido_ate', '>', now())
                ->first();

            $usuario = Usuario::whereKey($usuarioId)
                ->where('ativo', true)
                ->first();

            if (! $token || ! $usuario) {
                return $this->unauthenticatedResponse($request);
            }

            $request->attributes->set('usuario', $usuario);
        }

        $admin = Admin::where('usuario_id', $usuario->id)->first();

        if (! $admin) {
            if ($this->expectsJson($request)) {
                return response()->json([
                    'message' => 'Acesso permitido somente para administradores.',
                    'erro' => 's',
                ], 403);
            }

            return redirect()->route('dashboard');
        }

        $request->attributes->set('admin', $admin);

        return $next($request);
    }

    private function unauthenticatedResponse(Request $request): RedirectResponse|JsonResponse
    {
        if ($this->expectsJson($request)) {
            return response()->json([
                'message' => 'Token inválido ou expirado.',
                'erro' => 's',
            ], 401);
        }

        return redirect()->route('login')
            ->withCookie(cookie()->forget('usuario_id'))
            ->withCookie(cookie()->forget('token'));
    }

    private function expectsJson(Request $request): bool
    {
        return $request->expectsJson() || $request->is('api/*');
    }
}
