<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Logado_adminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Recupera o usuário autenticado pelo middleware de login
        $usuario = $request->attributes->get('usuario');

        // Se não existir usuário autenticado
        if (! $usuario) {
            return redirect('/login')
                ->with('error', 'Faça login para continuar.');
        }

        // Verifica se o usuário possui cadastro de administrador
        $isAdmin = Admin::where('usuario_id', $usuario->id)->exists();

        // Bloqueia usuários comuns
        if (! $isAdmin) {
            return redirect()->route('minha.area')
                ->with('error', 'Você não tem permissão para acessar essa área.');
        }

        // Administrador autorizado
        return $next($request);
    }
}
